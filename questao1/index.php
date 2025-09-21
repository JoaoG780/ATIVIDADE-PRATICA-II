<?php 

  $frutas = [];

  for ($i = 1; $i <= 5; $i++) {
    $frutas[] = readline("Digite a fruta ". $i .": ");
  }
  sort($frutas);
  
  echo("\nFrutas em ordem alfabetica: \n");
  foreach($frutas as $fruta) {
    echo("- $fruta\n");
  }
  
  ?>