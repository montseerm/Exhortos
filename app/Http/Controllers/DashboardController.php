<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Exhorto\Estadistica as ExhortoEstadistica;

class DashboardController
{
    protected $estadistica;

    public function __construct(ExhortoEstadistica $estadistica)
    {
        $this->estadistica = $estadistica;
    }

    public function index()
    {
        return view('dashboard');
    }
}
