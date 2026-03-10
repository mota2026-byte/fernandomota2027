<?php
echo "--- Atividade 3 ---\n";
$nota1 = 7.5;
$nota2 = 8.0;
$nota3 = 6.0;

$media = ($nota1 + $nota2 + $nota3) / 3;
echo "Média: " . number_format($media, 2) . "\n";

if ($media >= 7) {
    echo "Status: Aprovado\n";
} else {
    echo "Status: Reprovado\n";
}
?>
