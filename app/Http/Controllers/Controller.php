<?php

namespace App\Http\Controllers;

use Dotenv\Util\Str;

abstract class Controller
{
    //
    public function getCountry(String $countryName)
    {
        // Logic to get country by name
        return $countryName;
    }
}
