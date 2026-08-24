@extends('layout')
@section('titulo', 'Exercicio 15')
@section('conteudo')
    <h1>Exercicio 15</h1>
        <form method="post" action="/exer15resp">
            <div class="mb-3">
                <label for="peso" class="form-label">Informe o seu peso:</label>
                <input type="number" id="peso" name="peso" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="altura" class="form-label">Informe a sua altura:</label>
                <input type="number" id="altura" name="altura" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($imc)
            <p>IMC: {{$imc}} .</p>
        @endisset
        <div>
            <a href="exer14">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer16">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')