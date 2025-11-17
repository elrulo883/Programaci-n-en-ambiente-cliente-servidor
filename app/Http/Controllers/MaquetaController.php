<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MaquetaController extends Controller
{
    /**
     * Muestra la sección de Inicio.
     */
    public function inicio(): View
    {
       // dd('PRUEBA DE FUNCIONAMIENTO:Estoy en MaquetaCOntroller@inicio');
        return view('dashboard', ['section' => 'Inicio']);
    }

    /**
     * Muestra la sección de Productos.
     */
    public function productos(): View
    {
        return view('dashboard', ['section' => 'Productos']);
    }

    /**
     * Muestra la sección de Clientes.
     */
    public function clientes(): View
    {
        return view('dashboard', ['section' => 'Clientes']);
    }

    /**
     * Muestra la sección de Reportes.
     */
    public function reportes(): View
    {
        return view('dashboard', ['section' => 'Reportes']);
    }

    /**
     * Muestra la sección de Configuración.
     */
    public function configuracion(): View
    {
        return view('dashboard', ['section' => 'Configuración']);
    }
    }
