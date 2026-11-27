<?php
class Configuracao
{
private static $instancia = null;
public $nomeSorveteria = 'Café Aroma';
public $pedidoMinimo = 8.00;
public $telefoneSorveteri = 11977914430;
public $horarioFuncionamento = '11:00 a 22:00';
public static function getInstance()
{
if (self::$instancia === null) {
self::$instancia = new Configuracao();
}
return self::$instancia;
}
}

?>