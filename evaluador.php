<?php
session_start();

$alerta = null;        // ['tipo' => 'success|danger|warning|info', 'mensaje' => '...']
$estudiante = null;    // arreglo asociativo
$materias = ["Matemática", "Programación", "Bases de Datos"]; // foreach mínimo 3

// -----------------------------
// POST -> procesar
// -----------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre  = trim($_POST["nombre"] ?? "");
    $edad    = trim($_POST["edad"] ?? "");
    $notaRaw = trim($_POST["nota"] ?? "");
    $carrera = trim($_POST["carrera"] ?? "");

    // Crear arreglo asociativo del estudiante
    $estudiante = [
        "nombre"  => $nombre,
        "edad"    => $edad,
        "nota"    => $notaRaw,
        "carrera" => $carrera
    ];

    // 1) Validar que la nota no esté vacía
    if ($notaRaw === "") {
        $alerta = [
            "tipo" => "warning",
            "mensaje" => "Advertencia: la nota no puede estar vacía."
        ];
    } else {
        // Convertir nota a número (para comparar)
        $nota = (float)$notaRaw;
        $estudiante["nota"] = $nota;

        // IF/ELSE
        if ($nota >= 70) {
            $alerta = ["tipo" => "success", "mensaje" => "Aprobado"];
        } else {
            $alerta = ["tipo" => "danger", "mensaje" => "Reprobado"];
        }
    }

    // Extra: PRG (POST -> Redirect -> GET)
    $_SESSION["alerta"] = $alerta;
    $_SESSION["estudiante"] = $estudiante;

    header("Location: evaluador.php");
    exit;
}

// -----------------------------
// GET -> mostrar (resultado PRG)
// -----------------------------
if (isset($_SESSION["alerta"])) {
    $alerta = $_SESSION["alerta"];
    unset($_SESSION["alerta"]);
}

if (isset($_SESSION["estudiante"])) {
    $estudiante = $_SESSION["estudiante"];
    unset($_SESSION["estudiante"]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Evaluador</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="bi bi-mortarboard-fill"></i> Evaluador de Notas
    </a>
  </div>
</nav>

<header class="bg-white py-4 border-bottom">
  <div class="container">
    <h1 class="h3 fw-bold mb-0">Tarea - Introducción a PHP</h1>
  </div>
</header>

<main class="container my-4">

  <!-- Resultado (alert Bootstrap con botón cerrar) -->
  <?php if ($alerta): ?>
    <div class="alert alert-<?= htmlspecialchars($alerta["tipo"]) ?> alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($alerta["mensaje"]) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
  <?php endif; ?>

  <!-- Formulario -->
  <section class="card shadow-sm mb-4">
    <div class="card-body">
      <h2 class="h5 mb-3">Formulario</h2>

      <form method="POST" action="evaluador.php" novalidate>
        <div class="row g-3">

          <div class="col-12 col-md-6">
            <label class="form-label" for="nombre">Nombre del estudiante</label>
            <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Ej: Víctor Víquez">
          </div>

          <div class="col-12 col-md-3">
            <label class="form-label" for="edad">Edad</label>
            <input class="form-control" type="number" id="edad" name="edad" min="0" placeholder="Ej: 22">
          </div>

          <div class="col-12 col-md-3">
            <label class="form-label" for="nota">Nota</label>
            <input class="form-control" type="number" id="nota" name="nota" min="0" max="100" step="0.01" placeholder="0-100">
          </div>

          <div class="col-12">
            <label class="form-label" for="carrera">Carrera</label>
            <input class="form-control" type="text" id="carrera" name="carrera" placeholder="Ej: Ingeniería en Sistemas">
          </div>

          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-send"></i> Evaluar
            </button>
            <a class="btn btn-outline-secondary" href="evaluador.php">
              Limpiar
            </a>
          </div>

        </div>
      </form>
    </div>
  </section>

  <!-- Datos del estudiante (arreglo asociativo) -->
  <section class="card shadow-sm mb-4">
    <div class="card-body">
      <h2 class="h5 mb-3">Datos del estudiante</h2>

      <?php if ($estudiante): ?>
        <ul class="list-group">
          <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars((string)$estudiante["nombre"]) ?></li>
          <li class="list-group-item"><strong>Edad:</strong> <?= htmlspecialchars((string)$estudiante["edad"]) ?></li>
          <li class="list-group-item"><strong>Nota:</strong> <?= htmlspecialchars((string)$estudiante["nota"]) ?></li>
          <li class="list-group-item"><strong>Carrera:</strong> <?= htmlspecialchars((string)$estudiante["carrera"]) ?></li>
        </ul>
      <?php else: ?>
        <div class="alert alert-info mb-0">
          Complete el formulario y presione <strong>Evaluar</strong>.
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- Lista de materias -->
  <section class="card shadow-sm">
    <div class="card-body">
      <h2 class="h5 mb-3">Materias</h2>

      <ul class="list-group">
        <?php foreach ($materias as $m): ?>
          <li class="list-group-item"><?= htmlspecialchars($m) ?></li>
        <?php endforeach; ?>
      </ul>

    </div>
  </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>