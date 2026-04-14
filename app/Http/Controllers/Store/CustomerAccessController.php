<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CustomerAccessController extends Controller
{
    public function login(): View
    {
        return view('store.auth.login');
    }
}
