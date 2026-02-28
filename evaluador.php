<?php
session_start();

$alerta = null;
$estudiante = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $edad = trim($_POST["edad"] ?? "");
    $carrera = trim($_POST["carrera"] ?? "");

    $matematica = $_POST["matematica"] ?? "";
    $programacion = $_POST["programacion"] ?? "";
    $bd = $_POST["bd"] ?? "";

    // Validar notas
    if ($matematica === "" || $programacion === "" || $bd === "") {
        $alerta = [
            "tipo" => "warning",
            "mensaje" => "Todas las notas deben ser ingresadas."
        ];
    } else {

        $materias = [
            "Matemática" => (float)$matematica,
            "Programación" => (float)$programacion,
            "Bases de Datos" => (float)$bd
        ];

        // Promedio
        $promedio = array_sum($materias) / count($materias);

        // Arreglo asociativo estudiante
        $estudiante = [
            "nombre" => $nombre,
            "edad" => $edad,
            "carrera" => $carrera,
            "materias" => $materias,
            "promedio" => $promedio
        ];

        // IF / ELSE obligatorio
        if ($promedio >= 70) {
            $alerta = ["tipo" => "success", "mensaje" => "Aprobado"];
        } else {
            $alerta = ["tipo" => "danger", "mensaje" => "Reprobado"];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Evaluador</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

<h2>Evaluador de Estudiantes</h2>

<?php if ($alerta): ?>
<div class="alert alert-<?= $alerta['tipo'] ?> alert-dismissible fade show">
    <?= $alerta['mensaje'] ?>
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST">

<div class="row g-3">

<div class="col-md-6">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control">
</div>

<div class="col-md-3">
<label>Edad</label>
<input type="number" name="edad" class="form-control">
</div>

<div class="col-md-3">
<label>Carrera</label>
<input type="text" name="carrera" class="form-control">
</div>

<div class="col-md-4">
<label>Matemática</label>
<input type="number" name="matematica" class="form-control" min="0" max="100">
</div>

<div class="col-md-4">
<label>Programación</label>
<input type="number" name="programacion" class="form-control" min="0" max="100">
</div>

<div class="col-md-4">
<label>Bases de Datos</label>
<input type="number" name="bd" class="form-control" min="0" max="100">
</div>

<div class="col-12">
<button class="btn btn-primary">Evaluar</button>
</div>

</div>

</form>

<?php if ($estudiante): ?>

<hr>

<h4>Datos del Estudiante</h4>

<ul class="list-group mb-3">
<li class="list-group-item"><b>Nombre:</b> <?= $estudiante["nombre"] ?></li>
<li class="list-group-item"><b>Edad:</b> <?= $estudiante["edad"] ?></li>
<li class="list-group-item"><b>Carrera:</b> <?= $estudiante["carrera"] ?></li>
<li class="list-group-item"><b>Promedio:</b> <?= number_format($estudiante["promedio"], 2) ?></li>
</ul>

<h5>Materias</h5>

<ul class="list-group">

<?php foreach ($estudiante["materias"] as $materia => $nota): ?>

<li class="list-group-item d-flex justify-content-between">
    <?= $materia ?>
    <span class="badge bg-primary"><?= $nota ?></span>
</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>