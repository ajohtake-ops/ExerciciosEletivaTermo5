@extends('layout')
@section('titulo', 'Exercicio 9')
@section('conteudo')
    <h1>Exercicio 9</h1>
        <form method="post" action="/exer9resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o valor do raio do círculo:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($areaC)
            <p>Área do círculo: {{$areaC}} </p>
        @endisset
        <div>
            <a href="exer8">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer10">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')