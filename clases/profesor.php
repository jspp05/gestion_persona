<?php

require_once "personas.php";

class Profesor extends Persona
{
    private $materia;

    public function __construct($nombre, $edad, $apellido, $correo, $materia)
    {
        parent::__construct($nombre, $edad, $apellido, $correo);

        $this->materia = $materia;
    }

    public function saludar()
    {
        return parent::saludar() .
        " y soy profesor de " .
        $this->materia;
    }
}