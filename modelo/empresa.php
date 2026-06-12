<?php

require_once 'Empleado.php';

class Empresa
{
    public $RazonSocial;
    public $Direccion;
    public $Empleados = array();

    public function MostrarEmpresa()
    {
        echo "razon social: " . $this->razonsocial . "<br>";
        echo "direccion: " . $this->direccion . "<br><br>";

        echo "empleados:<br><br>";

        foreach ($this->empleados as $empleado) {
            $empleado->MostrarEmpleado();
        }
    }
}