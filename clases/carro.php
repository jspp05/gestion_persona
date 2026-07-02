<?php
class carro
{
    public $marca;
    public $modelo;
    public $color;

    public function __construct($marca, $modelo, $color)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
    }

    public function mostrarInformacion()
    {
        echo "El carro es de marca: " . $this->marca . ", modelo: " . $this->modelo . ", color: " . $this->color . "<br>";
    }

}
?>