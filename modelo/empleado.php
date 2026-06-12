<?php

class Empleado
{
    public $Nombre;
    public $Apellido;
    public $Puesto;

    public function MostrarEmpleado()
    {
        echo "nombre: " . $this->nombre . "<br>";
        echo "apellido: " . $this->apellido . "<br>";
        echo "puesto: " . $this->puesto . "<br><br>";
    }
}