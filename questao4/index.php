<?php

$matrizA = [];
$matrizB = [ ];

echo"\n";
echo"Matriz 1:\n";
echo"\n";
for($i=0; $i<3; $i++) {
  for($j=0; $j<3; $j++) {
    $valor = readline("Digite o número da posição [$i][$j]: ");
    $matrizA[$i][$j] = $valor;
  }
}
echo"\n";
echo"Matriz 2:\n";
echo"\n";
for($i=0; $i<3; $i++) {
  for($j=0; $j<3; $j++) {
    $valor = readline("Digite o número da posição [$i][$j]: ");
    $matrizB[$i][$j] = $valor;
  }
}

for($i=0; $i<3; $i++) {
  for($j=0; $j<3; $j++) {
    $matrizSoma[$i][$j] = $matrizA[$i][$j] + $matrizB[$i][$j];
  }
}

echo "\nA soma das matrizes é:\n";
  foreach ($matrizSoma as $linha) {
    echo implode(" ", $linha) . "\n";
  }

?>