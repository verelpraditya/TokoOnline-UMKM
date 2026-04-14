<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;

class StoreInfoController extends Controller
{
    public function show()
    {
        $store = config('store');

        return view('store.info', compact('store'));
    }
}
