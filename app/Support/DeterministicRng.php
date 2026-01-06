<?php

namespace App\Support;

final class DeterministicRng
{
    private int $state;

    public function __construct(string $seed)
    {
        // Unsigned 32-bit seed, deterministic across platforms
        $this->state = (int) sprintf('%u', crc32($seed));
        if ($this->state === 0) {
            $this->state = 123456789;
        }
    }

    public function nextInt(int $min, int $max): int
    {
        if ($max < $min) {
            [$min, $max] = [$max, $min];
        }

        // LCG (ANSI C-ish)
        $this->state = (1103515245 * $this->state + 12345) & 0x7fffffff;

        $range = $max - $min + 1;
        if ($range <= 0) {
            return $min;
        }

        return $min + ($this->state % $range);
    }

    public function nextFloat(float $min, float $max, int $precision = 2): float
    {
        if ($max < $min) {
            [$min, $max] = [$max, $min];
        }

        $scaled = $this->nextInt(0, 1_000_000) / 1_000_000;
        $val = $min + ($scaled * ($max - $min));

        return round($val, $precision);
    }

    /**
     * @return array<int, int>
     */
    public function nextIntSeries(int $count, int $min, int $max): array
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $this->nextInt($min, $max);
        }
        return $out;
    }
}

