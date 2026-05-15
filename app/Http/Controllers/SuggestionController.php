<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function index()
    {
        $sugestoes = Product::whereRaw('current_stock < ideal_stock')
            ->orderBy('current_stock')
            ->get()
            ->map(function ($product) {
                $product->sugerido = $product->ideal_stock - $product->current_stock;
                $product->urgente = $product->current_stock <= $product->min_stock;
                return $product;
            });

        $totalComprar = $sugestoes->sum('sugerido');
        $valorEstimado = $sugestoes->sum(function ($p) {
            return $p->sugerido * $p->cost_average;
        });

        return view('suggestions.index', compact('sugestoes', 'totalComprar', 'valorEstimado'));
    }
}