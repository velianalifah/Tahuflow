<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Display a listing of customer accounts.
     */
    public function index()
    {
        $customers = Customer::with('user')->orderBy('id', 'desc')->get();
        $totalCustomers = $customers->count();
        $registeredAccounts = $customers->whereNotNull('user_id')->count();

        return view('customers.index', compact('customers', 'totalCustomers', 'registeredAccounts'));
    }

    /**
     * Admin creates a new customer account (pelanggan).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:25',
            'address' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Create User account with role 'pelanggan'
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'pelanggan',
            ]);

            // 2. Create or link Customer record
            Customer::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        });

        return redirect()->route('customers.index')->with('success', "Akun pelanggan {$validated['name']} ({$validated['email']}) berhasil dibuat! Pelanggan kini dapat login.");
    }
}
