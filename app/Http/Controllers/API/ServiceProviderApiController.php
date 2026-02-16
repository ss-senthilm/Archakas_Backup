<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceProvider;

class ServiceProviderApiController extends Controller
{
    public function store(Request $request)
    {
        $provider = ServiceProvider::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Service provider created successfully',
            'data' => $provider
        ], 201);
    }
}

