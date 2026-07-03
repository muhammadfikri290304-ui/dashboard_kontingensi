<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Bencana;
use App\Models\Ancaman;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::count();
        $totalBencana = Bencana::count();
        $totalAncaman = Ancaman::count();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalBencana',
            'totalAncaman'
        ));
    }
}