<?php
$Nome = $_POST['nome'] ?? "";
$Idade = $_POST['idade'] ?? "";
$Peso = $_POST['peso'] ?? "";
$Altura = $_POST['altura'] ?? "";
$IMC = $Peso / ($Altura ** 2);
echo  "$Nome você esta com $Idade anos e seu IMC de: " . (int)$IMC . "<br>";
if ($IMC < 18.5) {
    echo "Você está abaixo do peso.";
} elseif ($IMC >= 18.5 && $IMC < 24.9) {
    echo "Você está com o peso normal.";
} elseif ($IMC >= 25 && $IMC < 29.9) {
    echo "Você está com sobrepeso.";
} elseif ($IMC >= 30 && $IMC < 34.9) {
    echo "Você está com obesidade grau I.";
} elseif ($IMC >= 35 && $IMC < 39.9) {
    echo "Você está com obesidade grau II.";
} else {
    echo "Você está com obesidade grau III.";
}
?>