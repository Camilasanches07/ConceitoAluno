<?php

require_once "ConceitoInterface.php";

class Aluno implements ConceitoInterface
{
    public $nota;

    public function verificarConceito()
    {
        if ($this->nota >= 9.0) {
            return self::EXCELENTE;

        } elseif ($this->nota >= 6.0) {
            return self::SATISFATORIO;

        } else {
            return self::REPROVADO;
        }
    }
}