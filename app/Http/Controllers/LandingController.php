<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Skill;

class LandingController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'skills'    => Skill::count(),
                'companies' => Company::count(),
            ];
        } catch (\Throwable $e) {
            report($e);
            $stats = null; // landing tetap tampil tanpa statistik
        }

        return view('dashboard', compact('stats'));
    }
}
