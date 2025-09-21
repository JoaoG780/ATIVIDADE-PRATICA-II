<?php

$numeros = [];

  for ($i = 1; $i <= 10; $i++) {
    $numeros[] = readline("Digite o ". $i ."º número: ");
  }
$pares = [];
$impares = [];

foreach($numeros as $numero) {
  if ($numero % 2 == 0) {
    $pares[] = $numero;
  } else {
    $impares[] = $numero;
  }
}

echo("\nNumeros pares:\n");
foreach($pares as $par) {
  echo("$par | ");
}
echo("\n");

echo("\nNumeros impares:\n");
foreach($impares as $impar) {
  echo("$impar | ");
}
echo("\n\n ");


?>