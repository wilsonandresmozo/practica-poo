<?php
/**
 * pages/flota.php — Lista todos los vehículos de la flota
 *
 * TODO 24: Carga todas las clases (igual que en index.php).
 *
 * TODO 25: Crea el mismo array $flota con todos los vehículos.
 *
 * TODO 26: Muestra una tabla o grid de tarjetas (tipo Bootstrap card).
 *   Cada tarjeta/fila debe mostrar:
 *     - Tipo de vehículo con su ícono (getTipo(), getIcono())
 *     - Marca y modelo
 *     - Año
 *     - Precio formateado (getPrecioFormateado())
 *     - Consumo por 100 km (consumoPor100km())
 *     - Combustible para 300 km (calcularCombustible(300))
 *     - Mensaje de arrancar() ← del contrato Conducible
 *     - Un enlace "Detalle" → detalle.php?tipo=auto (o moto, camion)
 *
 *   REGLA: usa htmlspecialchars() en todos los valores de texto.
 *   POLIMORFISMO: llama a los mismos métodos para todos sin importar la clase.
 *
 * BONUS TODO: Agrega un filtro por tipo de vehículo ($_GET['tipo']).
 */

require_once __DIR__ . '/../includes/header.php';
// TODO 24-26: ???
require_once __DIR__ . '/../includes/footer.php';



$titulo = 'Flota';


require_once __DIR__ . '/../classes/Conducible.php';
require_once __DIR__ . '/../classes/Vehiculo.php';
require_once __DIR__ . '/../classes/Auto.php';
require_once __DIR__ . '/../classes/Moto.php';
require_once __DIR__ . '/../classes/Camion.php';

// Crear flota
$flota = [
    new Auto('Toyota', 'Corolla', 2022, 75000000),
    new Auto('Ford', 'Mustang', 2023, 180000000, 2),
    new Moto('Honda', 'CB500', 2021, 25000000, 500),
    new Moto('Yamaha', 'R1', 2023, 60000000, 1000),
    new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5),
];

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Lista de vehículos</h1>

<table border="1">
<tr>
    <th>Tipo</th>
    <th>Marca</th>
    <th>Modelo</th>
    <th>Año</th>
    <th>Precio</th>
    <th>Consumo 100km</th>
    <th>Combustible 300km</th>
    <th>Arranque</th>
    <th>Detalle</th>
</tr>

<?php foreach ($flota as $v): ?>
<tr>
    <td><?= htmlspecialchars($v->getTipo()) ?></td>
    <td><?= htmlspecialchars($v->getMarca()) ?></td>
    <td><?= htmlspecialchars($v->getModelo()) ?></td>
    <td><?= htmlspecialchars($v->getAnio()) ?></td>
    <td><?= htmlspecialchars($v->getPrecioFormateado()) ?></td>
    <td><?= htmlspecialchars($v->consumoPor100km()) ?></td>
    <td><?= htmlspecialchars($v->calcularCombustible(300)) ?></td>
    <td><?= htmlspecialchars($v->arrancar()) ?></td>
    <td>
        <a href="detalle.php?tipo=<?= strtolower($v->getTipo()) ?>">
            Ver
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>