<?php

class Motorista
{
    private string $nome;
    private string $cpf;
    private string $cnh;
    private int $validadeCnh;

    public function __construct(string $nome, string $cpf, string $cnh, int $validadeCnh){
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->cnh = $cnh;
        $this->validadeCnh = $validadeCnh;
    }


    public function setNome(string $nome): void{
        if (empty($nome)) {
            echo "Nome inválido <br>";
            return;}

        $this->nome = $nome;
    }


    public function getNome(): string{
        return $this->nome;
    }


    public function setCpf(string $cpf): void{
        $this->cpf = $cpf;
    }


    public function getCpf(): string{
        return $this->cpf;
    }


    public function setCnh(string $cnh): void{
        $this->cnh = $cnh;
    }



    public function getCnh(): string{
        return $this->cnh;
    }


    public function setValidadeCnh(int $validadeCnh): void{
        $this->validadeCnh = $validadeCnh;
    }


    public function getValidadeCnh(): int{
        return $this->validadeCnh;
    }
}