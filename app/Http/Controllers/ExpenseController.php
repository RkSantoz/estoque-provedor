<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $expenses = Expense::whereYear('date', $year)->whereMonth('date', $month)->orderBy('date', 'desc')->get();
        $total = $expenses->sum('amount');
        return view('expenses.index', compact('expenses', 'total', 'month', 'year'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'category' => 'required|string|max:100',
            'note' => 'nullable|string'
        ]);

        $mes = date('m', strtotime($request->date));
        $ano = date('Y', strtotime($request->date));
        $receitaMes = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');
        $despesasMesAtual = Expense::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');

        if (($despesasMesAtual + $request->amount) > $receitaMes) {
            return back()->with('error', 'Despesa excede a receita do mês. Não é possível lançar.')->withInput();
        }

        Expense::create([
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
            'category' => $request->category,
            'user_id' => Auth::id(),
            'note' => $request->note
        ]);

        return redirect()->route('expenses.index')->with('success', 'Despesa cadastrada com sucesso!');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'category' => 'required|string|max:100',
            'note' => 'nullable|string'
        ]);

        $mes = date('m', strtotime($request->date));
        $ano = date('Y', strtotime($request->date));
        $receitaMes = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');
        $despesasMesAtual = Expense::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');

        if ($expense->date->format('m') === $mes && $expense->date->format('Y') === $ano) {
            $despesasMesAtual -= $expense->amount;
        }

        if (($despesasMesAtual + $request->amount) > $receitaMes) {
            return back()->with('error', 'Despesa excede a receita do mês. Não é possível lançar.')->withInput();
        }

        $expense->update($request->all());
        return redirect()->route('expenses.index')->with('success', 'Despesa atualizada!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Despesa removida!');
    }
}