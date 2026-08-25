@extends('layout')
@section('titulo', 'Exercicio 16')
@section('conteudo')
    <h1>Exercicio 16</h1>
        <form method="post" action="/exer16resp">
            <div class="mb-3">
                <label for="preco" class="form-label">Informe o preço do produto:</label>
                <input type="number" id="preco" name="preco" step="any" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="percentual" class="form-label">Informe o percentual de desconto:</label>
                <input type="number" id="percentual" name="percentual" step="any" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($desc)
            <p>Preço com desconto: {{$desc}} .</p>
        @endisset
        <div>
            <a href="exer15">
                <button class="btn btn-primary">Exercício Anterior</button>
            </a>
            <a href="exer17">
                <button class="btn btn-primary">Próximo exercício</button>
            </a>    
        </div>
@endsection('conteudo')