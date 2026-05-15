<?php

namespace App\Http\Controllers;

use App\Models\Revenue;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $revenues = Revenue::with('user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $total = $revenues->sum('amount');
        $totalQtd = $revenues->sum('quantity');

        return view('revenues.index', compact('revenues','totalQtd', 'total', 'month', 'year'));
    }

    public function create()
    {
        return view('revenues.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        $revenue = new Revenue();
        $revenue->description = $request->description;
        $revenue->amount = $request->amount;
        $revenue->quantity = (int) $request->quantity;
        $revenue->date = $request->date;
        $revenue->category = 'service';
        $revenue->user_id = auth()->id();
        $revenue->save();

        return redirect()->route('revenues.index')->with('success', 'Receita registrada!');
    }

    public function edit(string $id)
    {
        $revenue = Revenue::findOrFail($id);
        return view('revenues.edit', compact('revenue'));
    }

    public function update(Request $request, string $id)
    {
        $revenue = Revenue::findOrFail($id);

        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        $revenue->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'quantity' => $request->quantity ?? 1,
            'date' => $request->date,
        ]);

        return redirect()->route('revenues.index')->with('success', 'Receita atualizada!');
    }

    public function destroy(string $id)
    {
        $revenue = Revenue::findOrFail($id);
        $revenue->delete();
        return redirect()->route('revenues.index')->with('success', 'Receita removida!');
    }
}
