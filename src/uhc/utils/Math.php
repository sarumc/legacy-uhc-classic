<?php

namespace uhc\utils;

class Math {

    public static function isBetween(int $value, int $min, int $max): bool {
        return $value >= $min && $value <= $max;
    }
}
