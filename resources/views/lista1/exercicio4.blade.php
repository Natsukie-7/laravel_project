@extends('layout')

@section('conteudo')
<h1>4. Crie um formulário que permita ao usuário inserir dois números. O script PHP deve dividir o
primeiro número pelo segundo e exibir o resultado. Inclua uma verificação para evitar divisão
por zero.</h1>

<form method="post" action="/lista1/exercicio4">
    @CSRF
    <div class="mb-3">
        <label for="valor1" class="form-label">Primeiro valor</label>
        <input type="number" id="valor1" name="valor1" class="form-control" required="">
    </div>
    
    <div class="mb-3">
        <label for="valor2" class="form-label">Segundo valor</label>
        <input type="number" id="valor2" name="valor2" class="form-control" required="">
    </div>

    <button type="submit" class="btn btn-primary">Enviar</button>
</form>

@isset($valor)
<p class="text-sucess">O valor da divisão é {{ $valor }}</p>
@endisset
@endsection