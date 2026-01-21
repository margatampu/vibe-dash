<?php

namespace App\Services\Models;

use App\Services\Constants\LevelNames;
use App\Services\Constants\PlanNames;

class Level
{
    use LevelNames, PlanNames;

    /**
     * Get folder name for level given
     * Replace space to '-' (dash)
     */
    public static function getFolderName(string $level): string
    {
        return str_replace(' ', '-', $level);
    }

    /**
     * Get all levels available in all plan
     */
    public static function getLevels(): array
    {
        return [
            self::PRE_A1_NAME => self::PRE_A1_NAME,
            self::A1_NAME => self::A1_NAME,
            self::A1_PLUS_NAME => self::A1_PLUS_NAME,
            self::A2_NAME => self::A2_NAME,
            self::A2_PLUS_NAME => self::A2_PLUS_NAME,
            self::B1_NAME => self::B1_NAME,
            self::B1_PLUS_NAME => self::B1_PLUS_NAME,
            self::B2_NAME => self::B2_NAME,
            self::B2_PLUS_NAME => self::B2_PLUS_NAME,
            self::C1_NAME => self::C1_NAME,
            self::C1_BRIDGE_NAME => self::C1_BRIDGE_NAME,
            self::PRE_A1_P1_NAME => self::PRE_A1_P1_NAME,
            self::PRE_A1_P2_NAME => self::PRE_A1_P2_NAME,
            self::A1_P1_NAME => self::A1_P1_NAME,
            self::A1_P2_NAME => self::A1_P2_NAME,
            self::A1_PLUS_P1_NAME => self::A1_PLUS_P1_NAME,
            self::A1_PLUS_P2_NAME => self::A1_PLUS_P2_NAME,
        ];
    }

    /**
     * Get all levels available
     */
    public static function getAllLevels(?string $plan = null): array
    {
        return match ($plan) {
            self::PRO_CODE => [
                self::A1_NAME => self::A1_NAME,
                self::A2_NAME => self::A2_NAME,
                self::B1_NAME => self::B1_NAME,
                self::B2_NAME => self::B2_NAME,
                self::C1_NAME => self::C1_NAME,
            ],
            self::NEO_JR_PLUS_CODE => [
                self::PRE_A1_P1_NAME => self::PRE_A1_P1_NAME,
                self::PRE_A1_P2_NAME => self::PRE_A1_P2_NAME,
                self::A1_P1_NAME => self::A1_P1_NAME,
                self::A1_P2_NAME => self::A1_P2_NAME,
                self::A1_PLUS_P1_NAME => self::A1_PLUS_P1_NAME,
                self::A1_PLUS_P2_NAME => self::A1_PLUS_P2_NAME,
            ],
            default => [
                self::PRE_A1_NAME => self::PRE_A1_NAME,
                self::A1_NAME => self::A1_NAME,
                self::A1_PLUS_NAME => self::A1_PLUS_NAME,
                self::A2_NAME => self::A2_NAME,
                self::A2_PLUS_NAME => self::A2_PLUS_NAME,
                self::B1_NAME => self::B1_NAME,
                self::B1_PLUS_NAME => self::B1_PLUS_NAME,
                self::B2_NAME => self::B2_NAME,
                self::B2_PLUS_NAME => self::B2_PLUS_NAME,
                self::C1_NAME => self::C1_NAME,
                self::C1_BRIDGE_NAME => self::C1_BRIDGE_NAME,
            ],
        };
    }
}
