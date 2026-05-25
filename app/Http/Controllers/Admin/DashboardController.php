<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Umkm;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser  = User::where('role', '!=', 'admin')->count();
        $totalUmkm  = Umkm::count();
        $umkmPending = Umkm::where('status', 'pending')->count();
        $umkmVerified = Umkm::where('status', 'verified')->count();

        return view('admin.dashboard', compact(
            'totalUser', 'totalUmkm', 'umkmPending', 'umkmVerified'
        ));
    }
}