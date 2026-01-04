<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('vendors')->whereNull('deleted_at'),
            ],
            'email' => [
                'nullable', 'email:rfc,dns',
                Rule::unique('vendors')->whereNull('deleted_at'),
            ],
            'phone' => [
    'nullable',
    'regex:/^[0-9]{10,15}$/',
    Rule::unique('vendors')->whereNull('deleted_at'),
],

            'address' => 'required|string|max:255',
            'tax_id' => [
                'nullable', 'string', 'max:50',
                Rule::unique('vendors')->whereNull('deleted_at'),
            ],
            'status' => 'required|in:active,inactive',
        ], [
            'name.unique'   => 'Nama vendor sudah digunakan.',
            'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan.',
            'phone.unique'  => 'Nomor telepon sudah digunakan.',
            'tax_id.unique' => 'NPWP sudah digunakan.',
        ]);

        try {
            Vendor::create($validated);

            return redirect()->route('vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
        } catch (QueryException $e) {
            Log::error('Error creating vendor: ' . $e->getMessage());

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat menyimpan data vendor.'
            ]);
        }
    }

    public function show(Vendor $vendor)
    {
        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('vendors')->ignore($vendor->id)->whereNull('deleted_at'),
            ],
            'email' => [
                'nullable', 'email:rfc,dns',
                Rule::unique('vendors')->ignore($vendor->id)->whereNull('deleted_at'),
            ],
           'phone' => [
    'nullable',
    'regex:/^[0-9]{10,15}$/',
    Rule::unique('vendors')->ignore($vendor->id)->whereNull('deleted_at'),
],

            'address' => 'required|string|max:255',
            'tax_id' => [
                'nullable', 'string', 'max:50',
                Rule::unique('vendors')->ignore($vendor->id)->whereNull('deleted_at'),
            ],
            'status' => 'required|in:active,inactive',
        ], [
            'name.unique'   => 'Nama vendor sudah digunakan.',
                'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan.',
            'phone.unique'  => 'Nomor telepon sudah digunakan.',
            'tax_id.unique' => 'NPWP sudah digunakan.',
        ]);

        try {
            $vendor->update($validated);

            return redirect()->route('vendors.index')->with('success', 'Vendor berhasil diperbarui.');
        } catch (QueryException $e) {
            Log::error('Error updating vendor: ' . $e->getMessage());

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat memperbarui data vendor.'
            ]);
        }
    }

    public function destroy(Vendor $vendor)
    {
        try {
            $vendor->delete();

            return redirect()->route('vendors.index')->with('success', 'Vendor berhasil dihapus.');
        } catch (QueryException $e) {
            Log::error('Error deleting vendor: ' . $e->getMessage());

            return redirect()->route('vendors.index')->withErrors([
                'error' => 'Gagal menghapus vendor.'
            ]);
        }
    }
}
