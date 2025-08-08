<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::latest()->paginate(10);
        return view('super_admin.sellers.index', compact('sellers'));
    }

    public function show(Seller $seller)
    {
        $transactions = $seller->transactions()->latest()->paginate(5);
        return view('super_admin.sellers.show', compact('seller', 'transactions'));
    }
}