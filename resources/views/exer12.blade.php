@extends('layout')
@section('titulo', 'Exercicio 12')
@section('conteudo')
    <h1>Exercicio 12</h1>
        <form method="post" action="/exer12resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe um valor para a base:</label>
                <input type="number" id="valor1" name="valor1" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="valor2" class="form-label">Informe um valor para o expoente:</label>
                <input type="number" id="valor2" name="valor2" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($potencia)
            <p>Potenciação: {{$potencia}} </p>
        @endisset
        <div>
            <a href="exer11">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer13">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')