<?php

namespace App\View\Components\Partials;

use Illuminate\View\Component;

class KpiCard extends Component
{
    public $label;
    public $value;
    public $color;
    public $subtext;
    public $subcolor;

    public function __construct($label, $value, $color = '#1E293B', $subtext = null, $subcolor = '#94A3B8')
    {
        $this->label = $label;
        $this->value = $value;
        $this->color = $color;
        $this->subtext = $subtext;
        $this->subcolor = $subcolor;
    }

    public function render()
    {
        return view('partials.kpi-card');
    }
}