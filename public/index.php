<?php

require_once "../clases/personas.php";
require_once "../clases/carro.php";
require_once "../clases/estudiante.php";

    $persona1=new personas("Juan", 20, "juansebastianparrapino8@gmail.com <br>", "Pino");
    $persona2=new personas("Sebastian", 25, "sebastian.parrilla@example.com <br>", "Parrilla");

    

    $carro1=new carro("Lamborghini", "urus", "azul");
    $carro2=new carro("Ferrari", "F8", "rojo");


    $estudiante1=new Estudiante("Maria", 22, "maria@example.com <br>", "Gonzalez");


    $persona1->saludar();
    $persona2->saludar();
    $carro1->mostrarInformacion();
    $carro2->mostrarInformacion();
    $estudiante1->saludar(); 
?>