<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProfileCard extends Component
{
    /**
     * Estas son las variables que se pasarán a la vista del componente
     */
    public string $name;
    public string $imageUrl;

    /**
     * El constructor recibe los datos desde la etiqueta <x-profile-card>
     *
     * @param string $name
     * @param string $imageUrl
     */
    public function __construct(string $name, string $imageUrl)
    {
        $this->name = $name;
        $this->imageUrl = $imageUrl;
    }

    /**
     * Esto le dice a Laravel qué vista usar
     */
    public function render(): View|Closure|string
    {
        return view('components.profile-card');
    }
}
