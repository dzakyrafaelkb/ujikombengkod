<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    // READ: Tampilkan daftar tipe pembayaran
    public function index()
    {
        $paymentTypes = PaymentType::latest()->get();
        return view('admin.payment_types.index', compact('paymentTypes'));
    }

    // CREATE: Tampilkan form tambah
    public function create()
    {
        return view('admin.payment_types.create');
    }

    // STORE: Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_types,name',
        ], [
            'name.required' => 'Nama tipe pembayaran wajib diisi.',
            'name.unique' => 'Tipe pembayaran ini sudah ada.'
        ]);

        PaymentType::create($request->all());

        return redirect()->route('admin.payment_types.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    // EDIT: Tampilkan form edit
    public function edit(PaymentType $paymentType)
    {
        return view('admin.payment_types.edit', compact('paymentType'));
    }

    // UPDATE: Simpan perubahan
    public function update(Request $request, PaymentType $paymentType)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_types,name,' . $paymentType->id,
        ]);

        $paymentType->update($request->all());

        return redirect()->route('admin.payment_types.index')
            ->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    // DELETE: Hapus data
    public function destroy(PaymentType $paymentType)
    {
        $paymentType->delete();

        return redirect()->route('admin.payment_types.index')
            ->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}