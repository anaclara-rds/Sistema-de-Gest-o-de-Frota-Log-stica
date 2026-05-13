<?php

class Veiculo
{
    private string $placa;
    private string $modelo;
    private float $capacidadeTanque;
    private float $combustivelAtual;

    public function __construct(string $placa, string $modelo, float $capacidadeTanque, float $combustivelAtual){
        $this->placa = $placa;
        $this->modelo = $modelo;
        $this->capacidadeTanque = $capacidadeTanque;
        $this->combustivelAtual = $combustivelAtual;
    }


    public function setPlaca(string $placa): void{
        $this->placa = $placa;
    }


    public function getPlaca(): string{
        return $this->placa;
    }


    public function setModelo(string $modelo): void{
        $this->modelo = $modelo;
    }


    public function getModelo(): string{
        return $this->modelo;
    }


    public function setCapacidadeTanque(float $capacidadeTanque): void{
        $this->capacidadeTanque = $capacidadeTanque;
    }


    public function getCapacidadeTanque(): float{
        return $this->capacidadeTanque;
    }


    public function setCombustivelAtual(float $combustivelAtual): void{
        $this->combustivelAtual = $combustivelAtual;
    }


    public function getCombustivelAtual(): float{
        return $this->combustivelAtual;
    }


    public function abastecer(float $litros): void{
        $this->combustivelAtual += $litros;
        echo "Veículo abastecido <br>";
    }


    public function viajar(float $distancia): void{
        $gasto = $distancia / 10;
        $this->combustivelAtual -= $gasto;
        echo "Viagem realizada <br>";
    }
}