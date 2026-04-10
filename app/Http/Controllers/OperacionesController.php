<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function sumar($num1, $num2)
    {
        $resultado = $num1 + $num2;
        return "La suma de $num1 y $num2 es: $resultado";
    }
    public function restar($num1, $num2)
    {
        $resultado = $num1 - $num2;
        return "La resta de $num1 y $num2 es: $resultado";
    }

    public function multiplicar($num1, $num2)
    {
        $resultado = $num1 * $num2;
        return "La multiplicación de $num1 y $num2 es: $resultado";
    }
    public function dividir($num1, $num2)
    {
        if ($num2 == 0) {
            return "No se puede dividir por cero.";
        }
        $resultado = $num1 / $num2;
        return "La división de $num1 entre $num2 es: $resultado";
    }

    public function cuadrado($lado){
        $resultado = $lado * $lado;
        return "El área del cuadrado con lado $lado es: $resultado";
    }
    public function rectangulo($base, $altura){
        $resultado = $base * $altura;
        return "El área del rectángulo con base $base y altura $altura es: $resultado";
    }
    public function triangulo($base, $altura){
        $resultado = ($base * $altura) / 2;
        return "El área del triángulo con base $base y altura $altura es: $resultado";
    }
    public function paralelogramo($base, $altura){
        $resultado = $base * $altura;
        return "El área del paralelogramo con base $base y altura $altura es: $resultado";
    }
    public function circulo($radio){
        $resultado = pi() * pow($radio, 2);
        return "El área del círculo con radio $radio es: $resultado";
    }
    public function trapecio($a, $b, $altura){
        $resultado = (($a + $b) / 2) * $altura;
        return "El área del trapecio con bases $a y $b y altura $altura es: $resultado";
    }
    public function cuadratica($a, $b, $c){
        $discriminante = pow($b, 2) - 4 * $a * $c;
        if ($discriminante < 0) {
            return "La ecuación no tiene soluciones reales.";
        } elseif ($discriminante == 0) {
            $raiz = -$b / (2 * $a);
            return "La ecuación tiene una solución real: x = $raiz";
        } else {
            $raiz1 = (-$b + sqrt($discriminante)) / (2 * $a);
            $raiz2 = (-$b - sqrt($discriminante)) / (2 * $a);
            return "La ecuación tiene dos soluciones reales: x1 = $raiz1 y x2 = $raiz2";
        }
    }
}
