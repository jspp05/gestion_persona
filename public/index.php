<?php

require_once "../clases/personas.php";

    $persona1=new personas("Juan", 20, "juansebastianparrapino8@gmail.com <br>", "Pino");
    

    $persona1->saludar();


    $persona2=new personas("Sebastian", 25, "sebastian.parrilla@example.com", "Parrilla");

    $persona2->saludar();

?>