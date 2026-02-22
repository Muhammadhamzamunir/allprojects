<?php

namespace App\Http\Controllers\Helpers;

use Illuminate\Support\Facades\Facade;

class Helper
{
    /**
     * @return Helper
     */
    public static function build(): Helper
    {
        return new self();
    }

    /**
     * @param $classname
     * @return false|int|string
     */
    public static function getModelName($classname): bool|int|string
    {
        if ($pos = strrpos($classname, '\\')) return substr($classname, $pos + 1);
        return $pos;
    }
}
