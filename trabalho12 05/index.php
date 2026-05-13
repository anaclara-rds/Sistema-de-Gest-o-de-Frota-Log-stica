<?php

require_once "Motorista.php";
require_once "Veiculo.php";
require_once "Viagem.php";

$motorista1 = new Motorista(
    "João",
    "123.456.789-10",
    "987654321",
    2025
);


$motorista2 = new Motorista(
    "Alice",
    "321.654.321-00",
    "852963147",
    2022
);

$veiculo1 = new Veiculo(
    "ABC1234",
    "Caminhão",
    100,
    50
);

$veiculo1->abastecer(20);
echo "<hr>";
$viagem1 = new Viagem(
    "São Paulo",
    200,
    $motorista1,
    $veiculo1
);

$viagem1->iniciarViagem();
$viagem1->gerarRelatorio();
echo "<hr>";


$viagem2 = new Viagem(
    "São Paulo",
    150,
    $motorista2,
    $veiculo1
);

$viagem2->iniciarViagem();