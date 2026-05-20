<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\ReportController; // <-- já existe, mas vou garantir

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 2FA
Route::get('/2fa', [App\Http\Controllers\TwoFactorController::class, 'show'])->name('2fa.show');
Route::post('/2fa', [App\Http\Controllers\TwoFactorController::class, 'verify'])->name('2fa.verify');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::middleware(['auth', 'role:admin'])->resource('expenses', App\Http\Controllers\ExpenseController::class);
    Route::middleware(['auth', 'role:admin'])->prefix('equipment-holds')->name('equipment-holds.')->group(function () {
        Route::get('/', [App\Http\Controllers\EquipmentHoldController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\EquipmentHoldController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\EquipmentHoldController::class, 'store'])->name('store');
        Route::get('/{equipmentHold}/edit', [App\Http\Controllers\EquipmentHoldController::class, 'edit'])->name('edit');
        Route::put('/{equipmentHold}', [App\Http\Controllers\EquipmentHoldController::class, 'update'])->name('update');
        Route::delete('/{equipmentHold}', [App\Http\Controllers\EquipmentHoldController::class, 'destroy'])->name('destroy');
        Route::get('/{equipmentHold}/returned', [App\Http\Controllers\EquipmentHoldController::class, 'markReturned'])->name('returned');
    });

    Route::get('/movements', [MovementController::class, 'index'])->name('movements.index');
    Route::get('/movements/create-in', [MovementController::class, 'createIn'])->name('movements.create-in');
    Route::get('/movements/create-out', [MovementController::class, 'createOut'])->name('movements.create-out');
    Route::post('/movements', [MovementController::class, 'store'])->name('movements.store');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Relatórios antigos (já existentes)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    // ========== NOVOS RELATÓRIOS (apenas admin) ==========
    Route::middleware(['role:admin'])->prefix('relatorios')->group(function () {
        // 1. Produtos com estoque baixo
        Route::get('produtos-baixo/pdf', [ReportController::class, 'produtosBaixoPdf'])->name('relatorios.produtos-baixo.pdf');
        Route::get('produtos-baixo/excel', [ReportController::class, 'produtosBaixoExcel'])->name('relatorios.produtos-baixo.excel');

        // 2. Movimentações por período
        Route::get('movimentacoes/pdf', [ReportController::class, 'movimentacoesPdf'])->name('relatorios.movimentacoes.pdf');
        Route::get('movimentacoes/excel', [ReportController::class, 'movimentacoesExcel'])->name('relatorios.movimentacoes.excel');

        // 3. Receitas do mês
        Route::get('receitas-mes/pdf', [ReportController::class, 'receitasMesPdf'])->name('relatorios.receitas-mes.pdf');
        Route::get('receitas-mes/excel', [ReportController::class, 'receitasMesExcel'])->name('relatorios.receitas-mes.excel');

        // 4. Despesas do mês
        Route::get('despesas-mes/pdf', [ReportController::class, 'despesasMesPdf'])->name('relatorios.despesas-mes.pdf');
        Route::get('despesas-mes/excel', [ReportController::class, 'despesasMesExcel'])->name('relatorios.despesas-mes.excel');

        // 5. Consolidado mensal
        Route::get('consolidado/pdf', [ReportController::class, 'consolidadoPdf'])->name('relatorios.consolidado.pdf');
        Route::get('consolidado/excel', [ReportController::class, 'consolidadoExcel'])->name('relatorios.consolidado.excel');
    });

    Route::get('/audits', [App\Http\Controllers\AuditController::class, 'index'])->name('audits.index');
    Route::resource('revenues', RevenueController::class);
    Route::get('/suggestions', [App\Http\Controllers\SuggestionController::class, 'index'])->name('suggestions.index');
    Route::get('/backup', [App\Http\Controllers\BackupController::class, 'download'])->name('backup.download');
});

require __DIR__ . '/auth.php';
