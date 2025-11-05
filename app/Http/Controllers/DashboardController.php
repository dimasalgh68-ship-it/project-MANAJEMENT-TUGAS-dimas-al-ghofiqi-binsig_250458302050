<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $user = Auth::user();
        $data = array(
            "title" => "Dashboard",
            "menuDashboard" => "active",
        );

        if (strtolower($user->jabatan) == 'admin') {
            // Admin dashboard: overall stats
            $data['totalUsers'] = User::count();
            $data['totalTugas'] = Tugas::count();
            $data['completedTugas'] = Tugas::whereNotNull('tanggal_selesai')->count();
            $data['pendingTugas'] = Tugas::whereNull('tanggal_selesai')->count();
            $data['isAdmin'] = true;
        } else {
            // Karyawan dashboard: personal stats
            $data['myTugas'] = Tugas::where('user_id', $user->id)->count();
            $data['myCompletedTugas'] = Tugas::where('user_id', $user->id)->whereNotNull('tanggal_selesai')->count();
            $data['myPendingTugas'] = Tugas::where('user_id', $user->id)->whereNull('tanggal_selesai')->count();
            $data['isAdmin'] = false;
        }

        return view('dashboard', $data);
    }

    public function admin()
    {
        $data = array(
            "title" => "Dashboard Admin",
            "menuDashboard" => "active",
            "totalUsers" => User::count(),
            "totalTugas" => Tugas::count(),
            "completedTugas" => Tugas::whereNotNull('tanggal_selesai')->count(),
            "pendingTugas" => Tugas::whereNull('tanggal_selesai')->count(),
            "isAdmin" => true,
        );

        return view('dashboard.admin', $data);
    }

    public function karyawan()
    {
        $user = Auth::user();
        $data = array(
            "title" => "Dashboard Karyawan",
            "menuDashboard" => "active",
            "myTugas" => Tugas::where('user_id', $user->id)->count(),
            "myCompletedTugas" => Tugas::where('user_id', $user->id)->whereNotNull('tanggal_selesai')->count(),
            "myPendingTugas" => Tugas::where('user_id', $user->id)->whereNull('tanggal_selesai')->count(),
            "isAdmin" => false,
        );

        return view('dashboard.karyawan', $data);
    }
}
