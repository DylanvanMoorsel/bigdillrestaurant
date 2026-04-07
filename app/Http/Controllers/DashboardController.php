<?php

namespace App\Http\Controllers;

use App\Models\ContactBericht;
use App\Models\MenuItem;

class DashboardController extends Controller
{
    public function index()
    {
        $aantalGerechten      = MenuItem::count();
        $ongelezeBerichten    = ContactBericht::where('gelezen', false)->count();
        return view('dashboard', compact('aantalGerechten', 'ongelezeBerichten'));
    }
}
