<!DOCTYPE html>
<html>
<head>
    <title>Contacto MVC</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="container">

    <h2>📩 Formulario de Contacto</h2>

    <form method="POST" action="index.php?action=guardar">

        <input type="text" name="nombre" placeholder="Nombre completo" required>

        <input type="email" name="correo" placeholder="Correo electrónico" required>

        <input type="text" name="asunto" placeholder="Asunto del mensaje" required>

        <textarea name="mensaje" placeholder="Escribe tu mensaje..." rows="6" required></textarea>

        <button type="submit">Enviar Mensaje</button>
    </form>

    <a href="index.php?action=listar">📋 Ver mensajes registrados</a>

</div>

</body>
</html>