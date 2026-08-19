@extends('layout')
@section('titulo', 'Exercicio 7')
@section('conteudo')
    <h1>Exercicio 7</h1>
        <form method="post" action="/exer7resp">
            <div class="mb-3">
                <label for="fah" class="form-label">Informe o valor de uma temperatura em graus Fahrenheit:</label>
                <input type="number" id="fah" name="fah" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($converte)
            <p>Celsius: {{$converte}} </p>
        @endisset
        <div>
            <a href="exer6">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer8">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')