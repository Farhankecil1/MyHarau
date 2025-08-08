<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Seller;
use App\Models\ModelPayment;
use Illuminate\Http\Request;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        // Menghitung total pengguna (role_id = 1)
        $totalUsers = User::where('role_id', 1)->count();
        
        // Menghitung total penjual (role_id = 0)
        $totalSellers = User::where('role_id', 0)->count();
        
        // Menghitung transaksi berhasil
        $successfulTransactions = ModelPayment::where('payment_status', 'berhasil')->count();
        
        // Menghitung total pendapatan
        $totalIncome = ModelPayment::where('payment_status', 'berhasil')->sum('total_paid');
        
        // Mengambil data pengguna terbaru (role_id = 1)
        $latestUsers = User::where('role_id', 1)
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
        
        // Mengambil data penjual terbaru (role_id = 0)
        $latestSellers = User::where('role_id', 0)
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
        
        
        return view('super_admin.dashboard', compact(
            'totalUsers', 
            'totalSellers', 
            'successfulTransactions', 
            'totalIncome', 
            'latestUsers', 
            'latestSellers', 
        
        ));
    

        return view('super_admin.dashboard');
    }

    }

    