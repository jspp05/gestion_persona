<?php

class Persona
{
    private $nombre;
    private $apellido;
    private $edad;
    private $correo;

    public function __construct($nombre, $edad, $apellido, $correo)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
        $this->correo = $correo;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getApellido()
    {
        return $this->apellido;
    }

    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    public function getEdad()
    {
        return $this->edad;
    }

    public function setEdad($edad)
    {
        $this->edad = $edad;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public function saludar()
    {
        return "Hola, mi nombre es " .
        $this->nombre . " " .
        $this->apellido .
        ", tengo " . $this->edad .
        " años y mi correo es " .
        $this->correo;
    }
}

?>