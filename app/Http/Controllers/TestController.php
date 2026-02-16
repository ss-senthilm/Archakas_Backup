<?php

namespace App\Http\Controllers;

use App\Imports\ServiceProviderImport;
use App\Models\Serviceprovider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class TestController extends Controller
{
    public function createUser(Request $request) {
        $user = User::updateOrCreate(['email' => 'admin@admin.com'],[
            'name' => 'Admin',
            'password' => Hash::make('admin'),
        ]);

        return response()->json(['message' => 'User created successfully']);
    }
}