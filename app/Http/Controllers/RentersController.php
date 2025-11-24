<?php

namespace App\Http\Controllers;

use App\Models\Renter;
use App\Models\User;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RentersController extends Controller
{
    public function index()
    {
        $renters = Renter::with(['user', 'property'])->get();
        $title = 'List Renters';
        return view('admin.renters.index', compact('renters', 'title'));
    }

    public function create()
    {
        $users = User::all();
        $properties = Property::all();
        $title = 'Tambah Renter';

        return view('admin.renters.create', compact('users', 'properties', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'property_id' => 'required',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        Renter::create($request->all());

        return redirect()->route('renters')->with('success', 'Renter berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $renter = Renter::findOrFail($id);
        $users = User::all();
        $properties = Property::all();
        $title = 'Edit Data Renter';

        return view('admin.renters.edit', compact('renter', 'users', 'properties', 'title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'property_id' => 'required',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $renter = Renter::findOrFail($id);
        $renter->update($request->all());
        return redirect()->route('renters')->with('success', 'Renter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $renter = Renter::FindOrFail($id);
        $renter->delete();
        return redirect()->route('renters')->with('success', 'Renter berhasil dihapus.');
    }
}