<?php
echo "--- Atividade 6 ---\n";
$taxaFixa = 5.00; // Exemplo de taxa: 1 USD = 5 BRL
$dolares = 100;
$reais = $dolares * $taxaFixa;
echo "\$$dolares USD é igual a R$" . number_format($reais, 2, ',', '.') . " BRL (Taxa: $taxaFixa)\n";
?>
