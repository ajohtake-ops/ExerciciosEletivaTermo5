@extends('layout')
@section('titulo', 'Exercicio 11')
@section('conteudo')
    <h1>Exercicio 11</h1>
        <form method="post" action="/exer11resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o valor do raio do círculo:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($perimetroC)
            <p>Perímetro do círculo: {{$perimetroC}} </p>
        @endisset
        <div>
            <a href="exer10">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer12">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')