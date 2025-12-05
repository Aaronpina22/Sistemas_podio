<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar visitante</title>
  <link rel="stylesheet" href="/Sistema_podio/style/editar.css">
</head>
<body>
  <h1>✏️ Editar visitante</h1>
  <form method="POST" action="actualizar.php">
    <input type="hidden" name="id" value="<?= $visitante['id'] ?>">
    <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($visitante['nombre']) ?>"></label>
    <label>Apellido: <input type="text" name="apellido" value="<?= htmlspecialchars($visitante['apellido']) ?>"></label>
    <label>Cédula: <input type="text" name="cedula" value="<?= htmlspecialchars($visitante['cedula']) ?>"></label>
    <label>Teléfono: <input type="text" name="telefono" value="<?= htmlspecialchars($visitante['telefono']) ?>"></label>
    <label>Autorizado por: <input type="text" name="autorizado_por" value="<?= htmlspecialchars($visitante['autorizado_por']) ?>"></label>
    <label>Piso destino:
      <select name="piso_destino">
        <?php
        foreach ($pisos as $p) {
          $selected = ($visitante['piso_destino'] === $p) ? 'selected' : '';
          echo "<option value=\"$p\" $selected>$p</option>";
        }
        ?>
      </select>
    </label>
    <label>Asunto: <input type="text" name="asunto" value="<?= htmlspecialchars($visitante['asunto']) ?>"></label>
    <label>Observaciones: <textarea name="observaciones"><?= htmlspecialchars($visitante['observaciones']) ?></textarea></label>
    <button type="submit">Guardar cambios</button>
  </form>
  <a href="consulta.php">← Volver</a>
</body>
</html>
