<?php

require_once "personas.php";

class Estudiante extends personas
{
    public function saludar()
    {
        parent::saludar();
        echo " y soy estudiante";
    }
}





?>