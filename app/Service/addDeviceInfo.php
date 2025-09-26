<?php

namespace App\Service;

use App\Models\UserDevice;
use Illuminate\Support\Str;
use Jenssegers\Agent\Facades\Agent;


class addDeviceInfo
{
    /**
     * Create a new class instance.
     */
    public function registerDevice()
    {
        $deviceInfo = $this->getDeviceInfo();
        $device = $this->createNewDevice($deviceInfo);
        session(['device_id' => $device->device_id]);
        return $device;
    }



    private function getDeviceInfo()
    {
        return [
            'device_name' => $this->generateDeviceName(),
            'device_type' => Agent::isMobile() ? 'mobile' : (Agent::isTablet() ? 'tablet' : 'desktop'),
            'browser' => Agent::browser(),
            'browser_version' => Agent::version(Agent::browser()),
            'platform' => Agent::platform(),
            'platform_version' => Agent::version(Agent::platform()),
            'user_agent' => Agent::getUserAgent(),
        ];
    }

    public function generateDeviceName()
    {
        return ucfirst(Agent::platform() . ' ' . ' ' . Agent::version(Agent::browser()));
    }




    private function createNewDevice(array $deviceInfo)
    {
        return UserDevice::updateOrCreate(
            // Kondisi pencarian (unik berdasarkan device_id)
            ['device_id' => $this->generateDeviceId()],

            // Data yang diupdate/insert
            [
                'device_name' => $deviceInfo['device_name'],
                'device_type' => $deviceInfo['device_type'],
                'platform' => $deviceInfo['platform'],
                'platform_version' => $deviceInfo['platform_version'],
                'browser' => $deviceInfo['browser'],
                'browser_version' => $deviceInfo['browser_version'],
                'last_active' => now(),
            ]
        );
    }

    private function generateDeviceId()
    {
        $rawString = request()->header('User-Agent') . request()->ip();
        $deviceId = hash('sha256', $rawString);

        return $deviceId;
    }
}
