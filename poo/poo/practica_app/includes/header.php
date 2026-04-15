<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- TODO 27a: Cambia el título por el nombre de tu app -->
  <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' — ' : '' ?>Flota · Práctica POO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    /* TODO 27b: Define la variable de color de tu app */
    :root { --color: #0d6efd; }
    body { background: #f0f2f5; }
    .navbar { background: #f0f2f5; }
    .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    code.i { background: #1e2a35; color: #79c0ff; padding: 2px 6px; border-radius: 4px; font-size:.88em; }
  </style>
</head>
<body>

<!-- TODO 27c: Crea el navbar con el nombre de tu empresa, links y un badge "POO Demo" -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <a class="navbar-brand" href="/index.php">
      POO Demo
    </a>

    <div class="navbar-nav">
      <a class="nav-link text-white" href="/index.php">Inicio</a>
      <a class="nav-link text-white" href="/pages/flota.php">Flota</a>
    </div>

  </div>
</nav>

<main class="container my-4">
