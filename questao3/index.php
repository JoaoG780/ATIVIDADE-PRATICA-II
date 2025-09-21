<?php

$produtos = [
  ["nome" => "Soda", "quantidade" => 3 , "preco" => 10.50 ],
  ["nome" => "Agua", "quantidade" => 7 , "preco" => 2.90 ],
  ["nome" => "Vinho", "quantidade" => 2 , "preco" => 39.9 ],
  ["nome" => "Suco", "quantidade" => 4 , "preco" => 12.50 ],
];

echo "--------------------------------------------------------\n";
echo "| Produto   | Quantidade | Preço Unidade | Valor Total |\n";
echo "--------------------------------------------------------\n";

foreach ($produtos as $produto) {
  $valorTotal = $produto['quantidade'] * $produto['preco'];

  printf(
    "| %-9s | %10d | R$ %10.2f | R$ %8.2f |\n",
    $produto['nome'],
    $produto['quantidade'],
    $produto['preco'],
    $valorTotal
  );
}
echo "--------------------------------------------------------\n";

?>