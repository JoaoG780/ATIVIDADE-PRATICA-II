<?php

function quadrado($lado) {
  return "\nA area do quadrado é = ".$lado**2;
}
function retangulo($base, $altura) {
  return "A area do retangulo é = ".$base * $altura;
}
function circulo($raio) {
  return "A area do circulo é = ".(3.1415 * ($raio**2));
}
function decisao($calculo) {
  if($calculo == 1) {
    $x = readline("Digite o Lado do Quadrado: ");
    echo quadrado($x);
  } else if($calculo == 2) {
    $x = readline("Digite o a Base do Retangulo: ");
    echo"\n";
    $y = readline("Digite o a Altura do Retangulo: ");
    echo"\n";
    echo retangulo($x, $y);
  } else if($calculo == 3) {
    $x = readline("Digite o Raio do Circulo: ");
    echo"\n";
    echo circulo($x);
  } else if($calculo == 0) {
      exit("\nFinalizando Programa\n\n");
  } else {
    die("\nOpção indisponivel. Encerrando programa...\n\n");
  }
}

echo"\n----Calculadora de Area----\n";
echo"\nQual Calculo deseja realizar?\n";
echo"\n[1]-Area do QUADRADO\n";
echo"[2]-Area do RETANGULO\n";
echo"[3]-Area do CIRCULO\n";
echo"[0]-Sair\n\n";

$calculo = readline("Resposta: ");
echo"\n";
echo decisao($calculo);

?>