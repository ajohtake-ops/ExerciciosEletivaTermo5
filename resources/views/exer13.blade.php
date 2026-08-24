@extends('layout')
@section('titulo', 'Exercicio 13')
@section('conteudo')
    <h1>Exercicio 13</h1>
        <form method="post" action="/exer13resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe um valor em metros:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($centimetro)
            <p>Em centímetro(s): {{$centimetro}} cm. </p>
        @endisset
        <div>
            <a href="exer12">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer14">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')