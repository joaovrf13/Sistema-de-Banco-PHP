<?php 

/********************
Titular: Vinicius Dias
Saldo atual: R$ 1000
*********************
1. Consultar saldo atual
2. Sacar valor
3. Depositar valor
4. Sair
*/

//esse codigo está sendo executado no terminal e não no navegador, por isso os \n
$titular = "João Victor ";
$Saldo = 1000;
do{
echo"*************************\n";
echo "Titular: $titular\n";
echo "Saldo atual: R$ $Saldo\n";
echo"*************************\n";

echo "1. Consultar saldo atual\n";
echo "2. Sacar valor\n";
echo "3. Depositar valor\n";
echo "4. Sair\n";

$opcao = (int) fgets(STDIN);




switch($opcao){
    case 1:
        echo "Seu saldo é de R$ $Saldo\n";
        break;
    case 2:
        echo "Digite o valor que deseja sacar:\n";
        $valorSacar = (float) fgets(STDIN);

        if ($valorSacar > $Saldo) {
           echo "Saldo insuficiente!\n ";
        }
        else {
            $Saldo -= $valorSacar;  
        }
        break;
    case 3:
        echo "Quanto deseja depositar?\n";
        $ValorDeposito = (float) fgets(STDIN);
        $Saldo += $ValorDeposito;
        break; 

    default:
     break;
};
}while($opcao != 4);
?>