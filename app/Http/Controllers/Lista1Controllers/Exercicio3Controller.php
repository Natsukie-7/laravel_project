<?php

namespace App\Http\Controllers\Lista1Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Exercicio3Controller extends Controller
{
    function render() 
    {
        return view('lista1.exercicio3');
    }

    function submit(Request $request)
    {
        $valor1 = $request->input('valor1');
        $valor2 = $request->input('valor2');

        return view('lista1.exercicio3', [
            'valor' => $valor1 * $valor2
        ]);
    }
}