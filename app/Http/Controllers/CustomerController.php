<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Display customer accounts and their order history summary.
     */
    public function index()
    {
        $customers = Customer::with(['user', 'sales' => function ($q) {
            $q->orderBy('id', 'desc');
        }])->orderBy('id', 'desc')->get();

        $totalCustomers = $customers->count();
        $registeredAccounts = $customers->whereNotNull('user_id')->count();
        $activeAccounts = $customers->filter(fn ($c) => $c->user && $c->user->is_active)->count();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'registeredAccounts',
            'activeAccounts'
        ));
    }

    /**
     * Download PDF recap of all orders for a specific customer.
     */
    public function historyPdf(Customer $customer)
    {
        $customer->load(['user', 'sales' => function ($q) {
            $q->with('items.product')->orderBy('date', 'desc')->orderBy('id', 'desc');
        }]);

        $pdf = Pdf::loadView('customers.history_pdf', compact('customer'))
            ->setPaper('a4', 'portrait');

        $slug = \Illuminate\Support\Str::slug($customer->name ?: 'pelanggan');
        return $pdf->download("Riwayat_Pesanan_{$slug}.pdf");
    }

    /**
     * Admin creates a new customer account (pelanggan).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'phone'    => 'required|string|max:25',
            'address'  => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'phone'     => $validated['phone'] ?? null,
                'address'   => $validated['address'] ?? null,
                'password'  => Hash::make($validated['password']),
                'role'      => 'pelanggan',
                'is_active' => true,
            ]);

            Customer::create([
                'user_id' => $user->id,
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'phone'   => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        });

        return redirect()->route('customers.index')->with('success', "Akun pelanggan {$validated['name']} ({$validated['email']}) berhasil dibuat!");
    }

    /**
     * Update customer profile info and optionally reset password or toggle account status.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'phone'        => 'required|string|max:25',
            'address'      => 'required|string',
            'new_password' => 'nullable|string|min:6',
            'is_active'    => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($customer, $validated, $request) {
            $customer->update([
                'name'    => $validated['name'],
                'phone'   => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            if ($customer->user) {
                $userData = [
                    'name'      => $validated['name'],
                    'phone'     => $validated['phone'] ?? null,
                    'address'   => $validated['address'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ];

                if (!empty($validated['new_password'])) {
                    $userData['password'] = Hash::make($validated['new_password']);
                }

                $customer->user->update($userData);
            }
        });

        return redirect()->route('customers.index')->with('success', "Data akun pelanggan {$customer->name} berhasil diperbarui.");
    }

    /**
     * Delete customer account if no sales transactions exist.
     */
    public function destroy(Customer $customer)
    {
        if ($customer->sales()->exists()) {
            return back()->withErrors([
                'customer' => "Pelanggan {$customer->name} memiliki riwayat transaksi sehingga tidak dapat dihapus. Nonaktifkan akun lewat tombol Edit Akun.",
            ]);
        }

        DB::transaction(function () use ($customer) {
            $user = $customer->user;
            $customer->delete();
            if ($user && $user->role !== 'admin') {
                $user->delete();
            }
        });

        return redirect()->route('customers.index')->with('success', "Akun pelanggan {$customer->name} berhasil dihapus.");
    }
}
