@extends('layout')
@section('titulo', 'Exercicio 4')
@section('conteudo')
    <h1>Exercicio 4</h1>
        <form method="post" action="/exer4resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o primeiro valor:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="valor2" class="form-label">Informe o segundo valor:</label>
                <input type="number" id="valor2" name="valor2" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($divide)
            <p>Divisão: {{$divide}} </p>
        @endisset
        <div>
            <a href="exer3">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer5">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')