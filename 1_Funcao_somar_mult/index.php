<?php

//Função soma dois valore;
function soma ($num1, $num2){ 
    $total = $num1 + $num2;
    return $total;
}

echo soma (20, 7);
echo "<br>";
echo soma (1250, 2500);

echo "<hr>";

//Função multiplicação dois valore;
function mult ($num1, $num2){ 
    $total = $num1 * $num2;
    return $total;
}

echo mult (30, 5);
echo "<br>";
echo mult (150, 20);
echo "<br>";
echo mult (120.5, 202.2);

echo "<hr>";

//Função run();
function run() {
    $resultado = mult (30, 10);
    
    echo "O resultado da multiplicação é: "   . $resultado;
}

run();

echo "<hr>";

//Função com operador modulo(%);
function validar_valor_par($valor) {

    return $valor % 2 == 0;
     
}

var_dump(validar_valor_par(4));
echo "<br>";
var_dump(validar_valor_par(22));
echo "<br>";
var_dump(validar_valor_par(37));
echo "<br>";
var_dump(validar_valor_par(7));
echo "<br>";
var_dump(validar_valor_par(45));
echo "<br>";
var_dump(validar_valor_par(16));
echo "<br>";

// Função divide
echo "<hr>";

Function divide($valor, $divisor) {
     if ($divisor == 0) {
        return " Erro: não é possivel dividir por 0.";
     } else {
        return $valor / $divisor;
     }

}

echo divide (20, 4);
echo "<br>";
echo divide (30, 0);
echo "<br>";
echo divide (125, 7);
echo "<br>";
echo divide (200, 0);


?>