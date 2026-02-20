<?php

namespace App\Http\Controllers\Lista1Controllers;

use Error;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Exercicio4Controller extends Controller
{
    function render() 
    {
        return view('lista1.exercicio4');
    }

    function submit(Request $request)
    {
        $valor1 = $request->input('valor1');
        $valor2 = $request->input('valor2');

        $value = "Divisão invalida";
        try {
            $value = $valor1 / $valor2;
        } catch (Error $err) {}

        return view('lista1.exercicio4', [
            'valor' => $value
        ]);
    }
}