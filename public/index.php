<?php

require_once "../clases/personas.php";

    $persona1=new personas();
    
    $persona1-> nombre = "Juan";
    $persona1-> apellido = "Pino";
    $persona1-> edad = 20;
    $persona1-> correo = "juansebastianparrapino8@gmail.com <br>";

    $persona1->saludar();


    $persona2=new personas();

    $persona2-> nombre = "Sebastian";
    $persona2-> apellido = "Parrilla";
    $persona2-> edad = 25;
    $persona2-> correo = "sebastian.parrilla@example.com";

    $persona2->saludar();

?>