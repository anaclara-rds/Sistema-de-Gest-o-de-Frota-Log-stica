<?php

class Viagem
{
    private string $destino;
    private float $distanciaTotal;

    private Motorista $motorista;
    private Veiculo $veiculo;

    public function __construct(string $destino, float $distanciaTotal,Motorista $motorista,Veiculo $veiculo){
        $this->destino = $destino;
        $this->distanciaTotal = $distanciaTotal;
        $this->motorista = $motorista;
        $this->veiculo = $veiculo;
    }

    public function setDestino(string $destino): void{
        $this->destino = $destino;
    }


    public function setDistanciaTotal(float $distanciaTotal): void{
        $this->distanciaTotal = $distanciaTotal;
    }


    public function setMotorista(Motorista $motorista): void{
        $this->motorista = $motorista;
    }


    public function setVeiculo(Veiculo $veiculo): void{
        $this->veiculo = $veiculo;
    }


    public function iniciarViagem(): void{
        if ($this->motorista->getValidadeCnh() < 2023) {
            echo "CNH vencida <br>";
            return;}

        $this->veiculo->viajar($this->distanciaTotal);
    }


    public function gerarRelatorio(): void{
        echo "Destino: " . $this->destino . "<br>";
        echo "Motorista: " . $this->motorista->getNome() . "<br>";
        echo "Veículo: " . $this->veiculo->getModelo() . "<br>";
        echo "Combustível restante: " . $this->veiculo->getCombustivelAtual() . " litros <br>";
    }
}