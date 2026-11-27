<?php
class PedidoService
{
    private $sabores ;
    private $total;
    private $forma_pagamento;

    function __construct($sabores,$total,$forma_pagamento){
    $this->sabores = $sabores;
    $this->total = $total;
    $this->forma_pagamento = $forma_pagamento;
    }

    function getsabore(){
        return $this->sabores;
    }

    function gettotal(){
        return $this->total;
    }
    function getforma_pagamento(){
        return $this->forma_pagamento;
        
    }


}

?>