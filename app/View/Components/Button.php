<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Propiedades públicas que se pasarán a la vista.
     */
    public string $href;
    public string $type;

    /**
     * Create a new component instance.
     *
     * Recibimos los atributos del HTML.
     * Damos un valor por defecto 'primary' al tipo.
     */
    public function __construct(string $href, string $type = 'primary')
    {
        $this->href = $href;
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
