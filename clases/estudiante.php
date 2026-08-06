<?php

require_once "personas.php";

class Estudiante extends Persona
{
    private $programa;

    public function __construct($nombre, $edad, $apellido, $correo, $programa)
    {
        parent::__construct($nombre, $edad, $apellido, $correo);

        $this->programa = $programa;
    }

    public function saludar()
    {
        return parent::saludar().
        " y estoy en el programa " .
        $this->programa;
    }
}