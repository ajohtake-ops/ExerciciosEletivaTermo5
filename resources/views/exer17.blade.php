@extends('layout')
@section('titulo', 'Exercicio 17')
@section('conteudo')
    <h1>Exercicio 17</h1>
        <form method="post" action="/exer17resp">
            <div class="mb-3">
                <label for="capital" class="form-label">Informe a capital:</label>
                <input type="number" id="capital" name="capital" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="taxa" class="form-label">Informe a taxa de juros:</label>
                <input type="number" id="taxa" name="taxa" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="periodo" class="form-label">Informe o periodo:</label>
                <input type="number" id="periodo" name="periodo" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($jurosS)
            <p>Juros simples: {{$jurosS}} .</p>
        @endisset
        <div>
            <a href="exer16">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer18">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')