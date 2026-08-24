@extends('layout')
@section('titulo', 'Exercicio 10')
@section('conteudo')
    <h1>Exercicio 10</h1>
        <form method="post" action="/exer10resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o valor da largura do retângulo:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="valor2" class="form-label">Informe o valor da altura do retângulo:</label>
                <input type="number" id="valor2" name="valor2" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($perimetroR)
            <p>Perímetro do retângulo: {{$perimetroR}} </p>
        @endisset
        <div>
            <a href="exer9">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer11">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')