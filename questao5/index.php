<?php

echo"\n---- Conversão de Temperaturas ( °C & °F ) ----\n\n";
echo"Qual conversão deseja realizar?\n\n";
echo"[1]-Celcius para Fahrenheit \n[2]-Fahrenheit para Celcius \n[0]-Sair\n\n";

$escala = readline("Resposta : ");
echo"\n";

if($escala == 1) {

  $temperatura = readline("Digite o valor da temperatura: ");
  $resultado = ($temperatura*1.8) + 32;
  echo"\n";
  echo"$temperatura °C = $resultado °F\n\n";

} else if($escala == 2) {

  $temperatura = readline("Digite o valor da temperatura: ");
  $resultado = ($temperatura-32) / 1.8;
  echo"\n";
  echo"$temperatura °C = $resultado °C\n\n";

} else if($escala == 0) {

    exit("\nFinalizando Programa\n\n");

} else {

  die("\nOpção indisponivel. Encerrando programa...\n\n");

}

?>