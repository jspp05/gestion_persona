<?php
class personas
{
    public $nombre;
    public $edad;
    public $correo;
    public $apellido;

    public function saludar()
    {
        echo "Hola mi nombre es:  " .$this->nombre. " " .$this->apellido. " y tengo: " .$this->edad. " años y mi correo es: " .$this->correo    ;
    }
}
?>