<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return view('admin.rooms.index');
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        // Implementar lógica de guardado
    }

    public function show($id)
    {
        return view('admin.rooms.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.rooms.edit', compact('id'));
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
