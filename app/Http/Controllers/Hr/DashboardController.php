<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('hr.dashboard.index');
    }
}
