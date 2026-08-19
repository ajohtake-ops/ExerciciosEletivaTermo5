@extends('layout')
@section('titulo', 'Exercicio 6')
@section('conteudo')
    <h1>Exercicio 6</h1>
        <form method="post" action="/exer6resp">
            <div class="mb-3">
                <label for="celsius" class="form-label">Informe o valor de uma temperatura em graus Celsius:</label>
                <input type="number" id="celsius" name="celsius" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($converte)
            <p>Fahrenheit: {{$converte}} </p>
        @endisset
        <div>
            <a href="exer5">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer7">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')