<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Plan;

class PricingController extends Controller
{
    public function show()
    {
        $individual = Plan::active()->individual()->orderBy('sort_order')->get();
        $school     = Plan::active()->school()->orderBy('sort_order')->get();
        return view('pricing', compact('individual', 'school'));
    }
}
