<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return view('admin.bookings.index');
    }

    public function create()
    {
        return view('admin.bookings.create');
    }

    public function store(Request $request)
    {
        // Implementar lógica de guardado
    }

    public function show($id)
    {
        return view('admin.bookings.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.bookings.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Implementar lógica de actualización
    }

    public function destroy($id)
    {
        // Implementar lógica de eliminación
    }
}
