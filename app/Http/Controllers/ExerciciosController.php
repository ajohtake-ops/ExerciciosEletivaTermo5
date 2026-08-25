<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExerciciosController extends Controller
{
    public function abrirFormExer1(){
        return view('exer1');
    }

    public function respostaExer1(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $soma = $valor1 + $valor2;

        return view('exer1',['soma' => $soma]);
    }

    public function abrirFormExer2(){
        return view('exer2');
    }

    public function respostaExer2(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $subtrai = $valor1 - $valor2;

        return view('exer2',['subtrai' => $subtrai]);
    }
    
    public function abrirFormExer3(){
        return view('exer3');
    }

    public function respostaExer3(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $multiplica = $valor1 * $valor2;

        return view('exer3',['multiplica' => $multiplica]);
    }

    public function abrirFormExer4(){
        return view('exer4');
    }

    public function respostaExer4(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;

        if($valor2 == 0){
            return view('exer4',['divide' => "Não é possível fazer divisão por 0." ]);
        }else{
            $divide = $valor1 / $valor2;
            return view('exer4',['divide' => $divide]);
        }
    }

    public function abrirFormExer5(){
        return view('exer5');
    }

    public function respostaExer5(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $valor3 = $request->valor3;
        $media = ($valor1 + $valor2 + $valor3) / 3;

        return view('exer5',['media' => $media]);
    }

    public function abrirFormExer6(){
        return view('exer6');
    }

    public function respostaExer6(Request $request){
        $celsius = $request->celsius;
        $converte =($celsius * 9 / 5) + 32;

        return view('exer6',['converte' => $converte]);
    }

    public function abrirFormExer7(){
        return view('exer7');
    }

    public function respostaExer7(Request $request){
        $fah = $request->fah;
        $converte = ($fah - 32) * (5 /9);

        return view('exer7',['converte' => $converte]);
    }   

    public function abrirFormExer8(){
        return view('exer8');
    }

    public function respostaExer8(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $areaR = $valor1 * $valor2;

        return view('exer8',['areaR' => $areaR]);
    }

    public function abrirFormExer9(){
        return view('exer9');
    }

    public function respostaExer9(Request $request){
        $valor1 = $request->valor1;
        $areaC = M_PI * $valor1**2;

        return view('exer9',['areaC' => $areaC]);
    }

    public function abrirFormExer10(){
        return view('exer10');
    }

    public function respostaExer10(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $perimetroR = 2 * ($valor1 + $valor2);

        return view('exer10',['perimetroR' => $perimetroR]);
    }

    public function abrirFormExer11(){
        return view('exer11');
    }

    public function respostaExer11(Request $request){
        $valor1 = $request->valor1;
        $perimetroC =2 * M_PI * $valor1;

        return view('exer11',['perimetroC' => $perimetroC]);
    }
    
    public function abrirFormExer12(){
        return view('exer12');
    }

    public function respostaExer12(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $potencia = $valor1 ** $valor2;

        return view('exer12',['potencia' => $potencia]);
    }

    public function abrirFormExer13(){
        return view('exer13');
    }

    public function respostaExer13(Request $request){
        $valor1 = $request->valor1;
        $centimetro = $valor1 * 100;

        return view('exer13',['centimetro' => $centimetro]);
    }

    public function abrirFormExer14(){
        return view('exer14');
    }

    public function respostaExer14(Request $request){
        $valor1 = $request->valor1;
        $milha = $valor1 * 0.621371;

        return view('exer14',['milha' => $milha]);
    }

    public function abrirFormExer15(){
        return view('exer15');
    }

    public function respostaExer15(Request $request){
        $peso = $request->peso;
        $altura = $request->altura;

        $imc = ($peso / ($altura**2));

        return view('exer15',['imc' => $imc]);
    }

    public function abrirFormExer16(){
        return view('exer16');
    }

    public function respostaExer16(Request $request){
        $preco = $request->preco;
        $percentual = $request->percentual;

        $desc = $preco - ($preco * ($percentual/100));

        return view('exer16',['desc' => $desc]);
    }

    public function abrirFormExer17(){
        return view('exer17');
    }

    public function respostaExer17(Request $request){
        $capital = $request->capital;
        $taxa = $request->taxa;
        $periodo = $request->periodo;
        $jurosS = $capital * ($taxa/100) * $periodo;

        return view('exer17',['jurosS' => $jurosS]);
    }

    public function abrirFormExer18(){
        return view('exer18');
    }

    public function respostaExer18(Request $request){
        $capital = $request->capital;
        $taxa = $request->taxa;
        $periodo = $request->periodo;
        $jurosC = $capital * ((1 + $taxa) ** $periodo);

        return view('exer18',['jurosC' => $jurosC]);
    }
    
    public function abrirFormExer19(){
        return view('exer19');
    }

    public function respostaExer19(Request $request){
        $dia = $request->input('dia');
        
        $hora = $dia * 24;
        $min = $hora * 60;
        $seg = $min * 60;

        $hms = "Horas: {$hora} | Minutos: {$min} | Segundos: {$seg}";

        return view('exer19', ['hms' => $hms]);
    }

    public function abrirFormExer20(){
        return view('exer20');
    }

    public function respostaExer20(Request $request){
        $distancia = $request-> dist;
        $tempo = $request-> temp;

        $vm = $distancia / $tempo;

        return view('exer20', ['vm' => $vm]);
    }
}