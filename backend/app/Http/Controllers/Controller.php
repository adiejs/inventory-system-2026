<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse; // <-- Pastikan ini ada

abstract class Controller
{
    use ApiResponse; // <-- Pastikan ini ada
}