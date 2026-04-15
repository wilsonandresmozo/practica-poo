<?php
/**
 * pages/detalle.php — Detalle de un tipo de vehículo
 *
 * TODO 29: Obtén el tipo del vehículo desde $_GET['tipo'].
 *   Crea UN objeto de ese tipo para mostrar su información detallada.
 *   Si el tipo no es válido, redirige a flota.php.
 *
 * TODO 30: Muestra en detalle:
 *   - Todos los datos del vehículo
 *   - El resultado de arrancar() y frenar()
 *   - Una tabla con el combustible para 100, 300, 500 y 1000 km
 *     (usa calcularCombustible() en un bucle)
 *   - Lo que devuelve echo $vehiculo; (magic method __toString)
 *   - Si es instanceof Auto: muestra las puertas
 *   - Si es instanceof Moto: muestra la cilindrada
 *   - Si es instanceof Camion: muestra capacidad de carga y ejes
 */

require_once __DIR__ . '/../includes/header.php';
// TODO 29-30: ???
require_once __DIR__ . '/../includes/footer.php';


$titulo = 'Detalle';

// Cargar clases
require_once __DIR__ . '/../classes/Conducible.php';
require_once __DIR__ . '/../classes/Vehiculo.php';
require_once __DIR__ . '/../classes/Auto.php';
require_once __DIR__ . '/../classes/Moto.php';
require_once __DIR__ . '/../classes/Camion.php';

// Obtener tipo
$tipo = $_GET['tipo'] ?? '';

switch ($tipo) {
    case 'auto':
        $vehiculo = new Auto('Toyota', 'Corolla', 2022, 75000000);
        break;
    case 'moto':
        $vehiculo = new Moto('Honda', 'CB500', 2021, 25000000, 500);
        break;
    case 'camion':
        $vehiculo = new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5);
        break;
    default:
        header('Location: flota.php');
        exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Detalle del vehículo</h1>

<p><?= $vehiculo ?></p>

<p>Arrancar: <?= $vehiculo->arrancar() ?></p>
<p>Frenar: <?= $vehiculo->frenar() ?></p>

<h3>Consumo</h3>

<table border="1">
<tr>
    <th>KM</th>
    <th>Combustible</th>
</tr>

<?php
$kms = [100, 300, 500, 1000];

foreach ($kms as $km): ?>
<tr>
    <td><?= $km ?></td>
    <td><?= $vehiculo->calcularCombustible($km) ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php
if ($vehiculo instanceof Auto) {
    echo "<p>Puertas: " . $vehiculo->getPuertas() . "</p>";
}

if ($vehiculo instanceof Moto) {
    echo "<p>Cilindrada: " . $vehiculo->getCilindrada() . "</p>";
}

if ($vehiculo instanceof Camion) {
    echo "<p>Capacidad: " . $vehiculo->getCapacidadTon() . "</p>";
    echo "<p>Ejes: " . $vehiculo-> getEjes() . "</p>";
}
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>