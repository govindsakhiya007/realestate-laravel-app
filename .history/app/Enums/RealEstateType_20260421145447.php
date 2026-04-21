<?php
namespace App\Enums;

enum RealEstateType:string
{
    case HOUSE='house';
    case DEPARTMENT='department';
    case LAND='land';
    case COMMERCIAL_GROUND='commercial_ground';

    public static function values()
    {
        return array_column(
            self::cases(),
            'value'
        );
    }
}