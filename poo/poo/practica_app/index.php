<?php
/**
 * index.php — Inicio de la app de flota vehicular
 *
 * TODO 20: Carga las 5 clases con require_once:
 *   - classes/Conducible.php
 *   - classes/Vehiculo.php
 *   - classes/Auto.php
 *   - classes/Moto.php
 *   - classes/Camion.php
 *
 * TODO 21: Crea al menos 2 instancias de cada clase:
 *   Autos:   new Auto('Toyota', 'Corolla', 2022, 75000000)
 *            new Auto('Ford',   'Mustang', 2023, 180000000, 2)
 *   Motos:   new Moto('Honda', 'CB500', 2021, 25000000, 500)
 *            new Moto('Yamaha','R1',    2023, 60000000, 1000)
 *   Camiones:new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5)
 *
 * TODO 22: Guárdalos todos en un solo array $flota = [...];
 *
 * TODO 23: Muestra en la página:
 *   a) Total de vehículos: count($flota)
 *   b) Total creados (estático): Vehiculo::getContador()
 *   c) Cuántos son Autos, Motos y Camiones (usa instanceof)
 *   d) Botón "Ver flota completa" → pages/flota.php
 */

$titulo = 'Flota de Vehículos';

// TODO 20: ???
// TODO 21 y 22: ???

require_once __DIR__ . '/includes/header.php';
?>

<!-- TODO 23: Tu contenido aquí -->
<!-- ??? -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php

$titulo = 'Inicio';

// Cargar clases
require_once __DIR__ . '/classes/Conducible.php';
require_once __DIR__ . '/classes/Vehiculo.php';
require_once __DIR__ . '/classes/Auto.php';
require_once __DIR__ . '/classes/Moto.php';
require_once __DIR__ . '/classes/Camion.php';

// Crear objetos
$auto1 = new Auto('Toyota', 'Corolla', 2022, 75000000);
$auto2 = new Auto('Ford', 'Mustang', 2023, 180000000, 2);

$moto1 = new Moto('Honda', 'CB500', 2021, 25000000, 500);
$moto2 = new Moto('Yamaha', 'R1', 2023, 60000000, 1000);

$camion1 = new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5);

$flota = [$auto1, $auto2, $moto1, $moto2, $camion1];


$total = count($flota);
$autos = 0;
$motos = 0;
$camiones = 0;

foreach ($flota as $v) {
    if ($v instanceof Auto) $autos++;
    if ($v instanceof Moto) $motos++;
    if ($v instanceof Camion) $camiones++;
}

require_once __DIR__ . '/includes/header.php';
?>

<h1>Resumen de la flota</h1>

<p>Total vehículos: <?= $total ?></p>
<p>Total creados: <?= Vehiculo::getContador() ?></p>
<p>Autos: <?= $autos ?></p>
<p>Motos: <?= $motos ?></p>
<p>Camiones: <?= $camiones ?></p>

<a href="pages/flota.php">Ver flota completa</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>