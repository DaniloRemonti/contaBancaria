<?php

include 'ContaBancaria.php';

class ContaCorrente extends ContaBancaria{
private $limite;

public function __construct($limite = 500){
parent::__construct();
$this->limite = isset($_SESSION['limite']) ? $_SESSION['limite'] : $limite;

}
public function getLimite(){
return $this->limite;

}
public function setLimite($limite){

$this->limite = $limite;
$_SESSION['limite'] = $this->limite;
}

public function sacar($quantidade){
$saldoDisponivel = $this->getSaldo() + $this->limite;
if($quantidade > 0 && $quantidade <=$saldoDisponivel){
if($quantidade > $this->getSaldo()){
$valorUsadoLimite = $quantidade - $this->getSaldo();
$this->setLimite($this->limite - $valorUsadoLimite);
$this->setSaldo(0);
echo "Saque de R$ $quantidade reais realizado, utilizando R$ $valorUsadoLimite do limite. <br> ";
echo "Limite restante: R$ " . number_format($this->limite,2,',','.') . "<br>";
}else{
    $this->setSaldo($this->getSaldo() - $quantidade);
    echo "Saque de R$ $quantidade reais realizado. <br>";
}

}

else{

echo "Saldo e limite insuficiente para saque. <br>";
}

}

}

?>