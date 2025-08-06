<?php

namespace App\Http\Controllers;

use App\Models\Pembina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PembinaController extends Controller
{
    public function index()
    {
        $pembinas = Pembina::all();
        return view('pembinas.index', compact('pembinas'));
    }

    public function create()
    {
        return view('pembinas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:pembinas',
            'password' => 'required|min:6'
        ]);

        Pembina::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('pembinas.index')->with('success', 'Pembina berhasil ditambahkan.');
    }

    public function edit(Pembina $pembina)
    {
        return view('pembinas.edit', compact('pembina'));
    }

    public function update(Request $request, Pembina $pembina)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:pembinas,email,' . $pembina->id,
            'password' => 'nullable|min:6'
        ]);

        $data = $request->only(['name', 'email']);
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $pembina->update($data);

        return redirect()->route('pembinas.index')->with('success', 'Pembina berhasil diupdate.');
    }

    public function destroy(Pembina $pembina)
    {
        $pembina->delete();
        return redirect()->route('pembinas.index')->with('success', 'Pembina berhasil dihapus.');
    }
}
