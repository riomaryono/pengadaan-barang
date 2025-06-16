<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Tampilkan semua customer
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('pages.customers.index', compact('customers'));
    }

    // Tampilkan form tambah customer
    public function create()
    {
        return view('pages.customers.create');
    }

    // Simpan customer baru
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:customers,email',
            'phone'   => 'nullable|string|max:20',
            'npwp'    => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'status'  => 'required|in:active,inactive',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    // Tampilkan detail customer
    public function show(Customer $customer)
    {
        return view('pages.customers.show', compact('customer'));
    }

    // Tampilkan form edit
    public function edit(Customer $customer)
    {
        return view('pages.customers.edit', compact('customer'));
    }

    // Update data customer
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone'   => 'nullable|string|max:20',
            'npwp'    => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'status'  => 'required|in:active,inactive',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer berhasil diperbarui.');
    }

    // Hapus customer (soft delete)
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }

    // Tampilkan customer aktif
    public function active()
    {
        $customers = Customer::active()->latest()->paginate(10);
        return view('pages.customers.index', compact('customers'));
    }

    // Tampilkan customer non-aktif
    public function inactive()
    {
        $customers = Customer::where('status', 'inactive')->latest()->paginate(10);
        return view('pages.customers.index', compact('customers'));
    }

    // Tampilkan customer yang dihapus (trashed)
    public function trashed()
    {
        $customers = Customer::onlyTrashed()->latest()->paginate(10);
        return view('pages.customers.trashed', compact('customers'));
    }

    // Restore customer yang dihapus
    public function restore($id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();
        return redirect()->route('customers.trashed')->with('success', 'Customer berhasil dipulihkan.');
    }

    // Hapus permanen customer
    public function forceDelete($id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->forceDelete();
        return redirect()->route('customers.trashed')->with('success', 'Customer berhasil dihapus permanen.');
    }
}