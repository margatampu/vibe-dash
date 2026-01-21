<?php

namespace App\Services\Models\Interfaces;

interface CanDisplayDesignatedValues
{
    /**
     * Return all available attribute label as array for options
     */
    public static function getAllAttributeLabels(): array;

    /**
     * Return all available attributes designated values
     */
    public static function getAllAttributeDesignatedValues(): array;

    /**
     * Return all available designated values as string label
     */
    public static function getAllAttributesDesignatedLabels(int $values): string;
}
