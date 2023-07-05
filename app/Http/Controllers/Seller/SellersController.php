<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;

class SellersController extends Controller
{
    public function index()
    {
        $sellers = Seller::has('products')->get();
        return response()->json(['data' => $sellers]);
    }

    public function show(int $id)
    {
        $seller = Seller::has('products')->findOrFail($id);
        return response()->json(['data' => $seller]);
    }
}
