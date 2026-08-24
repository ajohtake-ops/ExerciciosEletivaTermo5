@extends('layout')
@section('titulo', 'Exercicio 14')
@section('conteudo')
    <h1>Exercicio 14</h1>
        <form method="post" action="/exer14resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe um valor em quilômetros:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($milha)
            <p>Em milhas(s): {{$milha}} . </p>
        @endisset
        <div>
            <a href="exer13">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer15">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')