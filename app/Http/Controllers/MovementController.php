<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\ProductSerial;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovementController extends Controller
{
    // Listar todas as movimentações
    public function index()
    {
        $movements = StockMovement::with(['product', 'user'])->orderBy('date', 'desc')->paginate(20);
        return view('movements.index', compact('movements'));
    }

    // Mostrar formulário de entrada
    public function createIn()
    {
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('movements.create-in', compact('products', 'suppliers'));
    }

    // Mostrar formulário de saída
    public function createOut()
    {
        $products = Product::orderBy('name')->get();
        return view('movements.create-out', compact('products'));
    }

    // Salvar a movimentação
    public function store(Request $request)
    {
        // Validação básica
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'subtype' => 'required|in:purchase,installation,repair,loss',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'unit_price' => 'required_without:total_price|nullable|numeric|min:0',
            'total_price' => 'required_without:unit_price|nullable|numeric|min:0',
        ]);

        // Calcular unit_price se total_price foi informado
        if ($request->filled('total_price') && !$request->filled('unit_price') && $request->quantity > 0) {
            $unitPrice = $request->total_price / $request->quantity;
            $request->merge(['unit_price' => $unitPrice]);
        }

        // Calcular total_price se unit_price foi informado
        if ($request->filled('unit_price') && !$request->filled('total_price') && $request->quantity > 0) {
            $totalPrice = $request->unit_price * $request->quantity;
            $request->merge(['total_price' => $totalPrice]);
        }

        $product = Product::where('id', $request->product_id)->lockForUpdate()->firstOrFail();

        // Verificar se é saída e se há estoque suficiente
        if ($request->type === 'out') {
            if ($product->current_stock < $request->quantity) {
                return back()->withErrors([
                    'quantity' => "Estoque insuficiente! Disponível: {$product->current_stock} unidades."
                ])->withInput();
            }
        }

        DB::transaction(function () use ($request, $product) {
            // Para saídas, usar o custo médio do produto como valor unitário se não informado
            if ($request->type === 'out' && !$request->filled('unit_price')) {
                $request->merge(['unit_price' => $product->cost_average]);
            }
            $unitPrice = $request->unit_price ?? 0;
            $totalPrice = $request->total_price ?? ($request->quantity * $unitPrice);

            // Criar a movimentação
            $movement = StockMovement::create([
                'product_id' => $request->product_id,
                'user_id' => auth()->id(),
                'type' => $request->type,
                'subtype' => $request->subtype,
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_price' => $totalPrice,
                'supplier_id' => $request->supplier_id,
                'note' => $request->note,
                'date' => $request->date,
            ]);

            if ($request->type === 'in') {
                // ENTRADA: recalcular custo médio
                $novoCusto = (($product->cost_average * $product->current_stock) + $totalPrice)
                    / ($product->current_stock + $request->quantity);

                $product->cost_average = round($novoCusto, 4);
                $product->current_stock += $request->quantity;

                // Registrar custo médio no momento
                $movement->cost_average_at_time = $product->cost_average;
                $movement->save();

                // Se tem controle de série e foram enviados números de série
                if ($product->enable_serial && $request->has('serials')) {
                    foreach ($request->serials as $serial) {
                        ProductSerial::create([
                            'product_id' => $product->id,
                            'serial_number' => $serial,
                            'status' => 'in_stock',
                            'stock_movement_in_id' => $movement->id,
                        ]);
                    }
                }
            } else {
                // SAÍDA: apenas subtrair
                $product->current_stock -= $request->quantity;

                // Registrar custo médio no momento da saída
                $movement->cost_average_at_time = $product->cost_average;
                $movement->save();

                // Se tem controle de série e foram selecionados
                if ($product->enable_serial && $request->has('serial_ids')) {
                    $status = $request->subtype === 'loss' ? 'lost' : 'used';
                    ProductSerial::whereIn('id', $request->serial_ids)
                        ->update([
                            'status' => $status,
                            'stock_movement_out_id' => $movement->id,
                        ]);
                }
            }

            $product->save();

            // Verificar estoque baixo e criar notificação
            if ($product->current_stock <= $product->min_stock) {
                Notification::create([
                    'message' => "{$product->name} está com estoque baixo ({$product->current_stock} unidades)",
                ]);
            }
        });

        return redirect()->route('movements.index')
            ->with('success', 'Movimentação registrada com sucesso!');
    }

    // Métodos padrão do resource (create e show não usaremos)
    public function create()
    {
        abort(404);
    }
    public function show(string $id)
    {
        abort(404);
    }
    public function edit(string $id)
    {
        abort(404);
    }
    public function update(Request $request, string $id)
    {
        abort(404);
    }
    public function destroy(string $id)
    {
        abort(404);
    }
}
