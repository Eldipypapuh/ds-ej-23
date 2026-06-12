<?php

require_once 'modelo/empresa.php';
require_once 'modelo/empleado.php';

$empresa = new Empresa();
$empresa->RazonSocial = "razonsocial";
$empresa->Direccion = "direccion";

$empleado1 = new Empleado();
$empleado1->Nombre = "nombre1";
$empleado1->Apellido = "apellido1";
$empleado1->Puesto = "puesto1";

$empleado2 = new Empleado();
$empleado2->Nombre = "nombre2";
$empleado2->Apellido = "apellido2";
$empleado2->Puesto = "puesto2";

$empleado3 = new Empleado();
$empleado3->Nombre = "nombre3";
$empleado3->Apellido = "apellido3";
$empleado3->Puesto = "puesto3";

$empleado4 = new Empleado();
$empleado4->Nombre = "nombre4";
$empleado4->Apellido = "apellido4";
$empleado4->Puesto = "puesto4";

$empleado5 = new Empleado();
$empleado5->Nombre = "nombre5";
$empleado5->Apellido = "apellido5";
$empleado5->Puesto = "puesto5";

$empresa->Empleados[] = $empleado1;
$empresa->Empleados[] = $empleado2;
$empresa->Empleados[] = $empleado3;
$empresa->Empleados[] = $empleado4;
$empresa->Empleados[] = $empleado5;

$empresa->MostrarEmpresa();