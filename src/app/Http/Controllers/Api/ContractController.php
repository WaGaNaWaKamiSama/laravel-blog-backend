<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;

class ContractController extends Controller
{
    public function index()
    {
        return Contract::all();
    }

    public function show($slug)
    {
        return Contract::where('slug', $slug)->firstOrFail();
    }
}