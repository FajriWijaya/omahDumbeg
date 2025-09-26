<?php

if (!function_exists('convertWeight')) {
    /**
     * Konversi berat antar satuan (mg, g, kg, ton).
     *
     * @param float $value
     * @param string $from
     * @param string $to
     * @return float
     */
    function convertWeight(float $value, string $from, string $to): float
    {
        $units = [
            'mg' => 0.001,     // 1 mg = 0.001 g
            'g'  => 1,         // 1 g
            'kg' => 1000,      // 1 kg = 1000 g
            'ton'=> 1000000,   // 1 ton = 1.000.000 g
        ];

        $from = strtolower($from);
        $to   = strtolower($to);

        if (!isset($units[$from]) || !isset($units[$to])) {
            throw new InvalidArgumentException("Satuan berat tidak dikenali: $from atau $to");
        }

        // konversi ke gram
        $inGrams = $value * $units[$from];

        // konversi ke target
        return $inGrams / $units[$to];
    }
}
