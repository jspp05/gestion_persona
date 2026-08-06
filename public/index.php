<?php

require_once "../clases/personas.php";
require_once "../clases/carro.php";
require_once "../clases/estudiante.php";
require_once "../clases/profesor.php";

$persona1 = new Persona("Juan", 20, "Pino", "juanp@email.com");
$persona2 = new Persona("Juan", 28, "Martinez", "juanm@email.com");

$carro1 = new Carro("Tesla", "2027", "negro");
$carro2 = new Carro("Toyota", "2026", "gris");

$estudiante1 = new Estudiante("Carlos", 25, "Mercado", "mercadocarlos@gmail.com", "ADSO");

$profesor1 = new Profesor("Oscar",30,"Moreno","oscar@gmail.com","Quimica");


$persona1->setNombre("Juan Alejandro");
$persona1->setEdad(15);
$persona2->setApellido("Rueda");


echo "Nombre: " . $persona1->getNombre() . "<br>";
echo "Edad: " . $persona1->getEdad() . "<br>";
echo "Apellido de la segunda persona: " . $persona2->getApellido() . "<br><br>";


// Mostrar información de las personas
$persona1->saludar();
$persona2->saludar();


// Mostrar información de los carros
$carro1->mostrarInformacion();
$carro2->mostrarInformacion();


// Mostrar información del estudiante
echo $estudiante1->saludar() . "<br>";


echo $profesor1->saludar();

?>