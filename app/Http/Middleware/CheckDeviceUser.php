<?php

namespace App\Http\Middleware;

use App\Models\UserDevice;
use App\Service\addDeviceInfo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDeviceUser
{

    protected $deviceService;

    public function __construct(addDeviceInfo $deviceService){
        $this->deviceService = $deviceService;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $this->deviceService->registerDevice();
        UserDevice::where('device_id', session('device_id'))->update(['last_active' => now()]);
        return $next($request);
    }
}
