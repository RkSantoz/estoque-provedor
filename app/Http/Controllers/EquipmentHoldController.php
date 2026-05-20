<?php

namespace App\Http\Controllers;

use App\Models\EquipmentHold;
use Illuminate\Http\Request;

class EquipmentHoldController extends Controller
{
    public function index()
    {
        $holds = EquipmentHold::orderBy('registered_date', 'desc')->get();
        return view('equipment-holds.index', compact('holds'));
    }

    public function create()
    {
        return view('equipment-holds.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'equipment_type' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'registered_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        EquipmentHold::create([
            'customer_name' => $request->customer_name,
            'equipment_type' => $request->equipment_type,
            'serial_number' => $request->serial_number,
            'address' => $request->address,
            'status' => 'pending',
            'registered_date' => $request->registered_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('equipment-holds.index')
            ->with('success', 'Equipamento registrado com sucesso.');
    }

    public function edit(EquipmentHold $equipmentHold)
    {
        return view('equipment-holds.edit', compact('equipmentHold'));
    }

    public function update(Request $request, EquipmentHold $equipmentHold)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'equipment_type' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'registered_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $equipmentHold->update($request->all());
        return redirect()->route('equipment-holds.index')
            ->with('success', 'Registro atualizado.');
    }

    public function destroy(EquipmentHold $equipmentHold)
    {
        $equipmentHold->delete();
        return redirect()->route('equipment-holds.index')
            ->with('success', 'Registro removido.');
    }

    public function markReturned(EquipmentHold $equipmentHold)
    {
        $equipmentHold->status = 'returned';
        $equipmentHold->returned_date = now();
        $equipmentHold->save();

        return redirect()->route('equipment-holds.index')
            ->with('success', 'Equipamento marcado como devolvido.');
    }
}
