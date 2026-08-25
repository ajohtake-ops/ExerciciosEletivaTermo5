@extends('layout')
@section('titulo', 'Exercicio 19')
@section('conteudo')
    <h1>Exercicio 19</h1>
        <form method="post" action="/exer19resp">
            <div class="mb-3">
                <label for="dia" class="form-label">Informe a quantidade de dias:</label>
                <input type="number" id="dia" name="dia" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($hms)
            <p>Horas / Minutos/ Segundos: {{$hms}} .</p>
        @endisset
        <div>
            <a href="exer18">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer20">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')