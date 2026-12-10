<?php
session_start();

$config = require '/etc/ti3062/db.php';

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(503);
    exit('No se pudo conectar a la base de datos.');
}

function limpiar($texto) {
    return htmlspecialchars(
        (string)$texto,
        ENT_QUOTES,
        'UTF-8'
    );
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(
        $_SESSION['csrf'],
        $_POST['csrf'] ?? ''
    )) {
        $error = 'Solicitud no valida.';
    } else {
        $categoria = filter_var(
            $_POST['categoria'] ?? null,
            FILTER_VALIDATE_INT
        );
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if (
            !$categoria ||
            strlen($titulo) > 150 ||
            $titulo === '' ||
            $descripcion === ''
        ) {
            $error = 'Completa correctamente los campos.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO incidencias
                    (categoria_id, titulo, descripcion)
                    VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $categoria,
                    $titulo,
                    $descripcion
                ]);

                header('Location: index.php?guardado=1');
                exit;
            } catch (PDOException $e) {
                $error = 'No se pudo guardar la incidencia.';
            }
        }
    }
}

if (isset($_GET['guardado'])) {
    $mensaje = 'Incidencia registrada correctamente.';
}

$categorias = $pdo->query(
    "SELECT id, nombre FROM categorias ORDER BY nombre"
)->fetchAll();

$incidencias = $pdo->query(
    "SELECT i.id, i.titulo, i.descripcion,
            i.fecha, c.nombre AS categoria
     FROM incidencias i
     INNER JOIN categorias c
     ON i.categoria_id = c.id
     ORDER BY i.id DESC
     LIMIT 100"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>TI3062 - Incidencias 18</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 20px;
    color: #1e293b;
}

.contenedor {
    max-width: 900px;
    margin: auto;
}

header {
    background: #1e40af;
    color: white;
    padding: 25px;
    border-radius: 10px;
}

section {
    background: white;
    padding: 25px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #0001;
}

input, select, textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    margin: 8px 0 15px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
}

button {
    background: #2563eb;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.registro {
    border-bottom: 1px solid #e2e8f0;
    padding: 15px 0;
    overflow-wrap: anywhere;
}

.exito { color: green; }
.error { color: red; }
</style>
</head>

<body>
<div class="contenedor">

<header>
    <h1>Gestión de Incidencias Informáticas</h1>
    <p>Proyecto TI3062 | NN = 18</p>
    <p>Arquitectura AWS con Ubuntu y MariaDB</p>
</header>

<section>
<h2>Registrar incidencia</h2>

<?php if ($mensaje): ?>
<p class="exito"><?= limpiar($mensaje) ?></p>
<?php endif; ?>

<?php if ($error): ?>
<p class="error"><?= limpiar($error) ?></p>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="csrf"
value="<?= limpiar($_SESSION['csrf']) ?>">

<label>Categoría</label>

<select name="categoria" required>
<option value="">Seleccionar categoría</option>

<?php foreach ($categorias as $c): ?>
<option value="<?= (int)$c['id'] ?>">
<?= limpiar($c['nombre']) ?>
</option>
<?php endforeach; ?>

</select>

<label>Título</label>
<input type="text" name="titulo"
maxlength="150" required>

<label>Descripción</label>
<textarea name="descripcion"
rows="4" required></textarea>

<button type="submit">Registrar incidencia</button>

</form>
</section>

<section>
<h2>Incidencias registradas</h2>

<?php if (!$incidencias): ?>
<p>No existen incidencias registradas.</p>
<?php endif; ?>

<?php foreach ($incidencias as $i): ?>

<div class="registro">
<h3><?= limpiar($i['titulo']) ?></h3>

<p><strong>Categoría:</strong>
<?= limpiar($i['categoria']) ?></p>

<p><?= nl2br(limpiar($i['descripcion'])) ?></p>

<small>
<?= limpiar($i['fecha']) ?>
</small>
</div>

<?php endforeach; ?>

</section>

</div>
</body>
</html>
