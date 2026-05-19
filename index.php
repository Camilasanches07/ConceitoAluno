<?php

require_once "interfaces/Aluno.php";

$aluno = new Aluno();

echo "Digite a nota do aluno: ";
$aluno->nota = (float) readline();

echo "\nResultado:\n";
echo $aluno->verificarConceito();