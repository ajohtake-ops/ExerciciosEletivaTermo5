@extends('layout')
@section('titulo', 'Exercicio 20')
@section('conteudo')
    <h1>Exercicio 20</h1>
        <form method="post" action="/exer20resp">
            <div class="mb-3">
                <label for="dist" class="form-label">Informe a distância percorrida:</label>
                <input type="number" id="dist" name="dist" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="temp" class="form-label">Informe o tempo ocorrido:</label>
                <input type="number" id="temp" name="temp" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($vm)
            <p>Velocidade Média: {{$vm}} .</p>
        @endisset
        <div>
            <a href="exer17">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer1">
                <button class="btn btn-primary">Primeiro exercício</button>
            </a>    
        </div>
@endsection('conteudo')