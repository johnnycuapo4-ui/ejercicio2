<!DOCTYPE html>
<html>
<head>
    <title>Mensajes Registrados</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="container">

    <h2>📋 Mensajes Registrados</h2>

    <a href="index.php">⬅ Volver al formulario</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Asunto</th>
            <th>Mensaje</th>
        </tr>

        <?php while($row = $mensajes->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['correo'] ?></td>
            <td><?= $row['asunto'] ?></td>
            <td><?= $row['mensaje'] ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>