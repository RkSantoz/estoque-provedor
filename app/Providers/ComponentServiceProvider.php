<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ComponentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::component('partials.kpi-card', \App\View\Components\Partials\KpiCard::class);
    }
}