<?php

namespace App\Http\Controllers;

use App\Models\Caregiver;
use App\Models\Product;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the dynamic Caregivers directory.
     */
    public function caregivers(): View
    {
        $caregivers = Caregiver::orderBy('id')->get();

        return view('caregiver', compact('caregivers'));
    }

    /**
     * Display the dynamic medical equipment shop.
     */
    public function shop(): View
    {
        $products = Product::orderBy('id')->get();

        return view('sells', compact('products'));
    }
}
