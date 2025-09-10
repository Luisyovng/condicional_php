<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Producción Semanal del Operario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <form method="post" action="">
        <h2>Registro de Producción (Lunes a Sábado)</h2>

        <label for="pl">Producción del Lunes:</label>
        <input type="number" name="pl" id="pl" required>

        <label for="pma">Producción del Martes:</label>
        <input type="number" name="pma" id="pma" required>

        <label for="pmi">Producción del Miércoles:</label>
        <input type="number" name="pmi" id="pmi" required>

        <label for="pj">Producción del Jueves:</label>
        <input type="number" name="pj" id="pj" required>

        <label for="pv">Producción del Viernes:</label>
        <input type="number" name="pv" id="pv" required>

        <label for="ps">Producción del Sábado:</label>
        <input type="number" name="ps" id="ps" required>

        <button type="submit" class="btn">Calcular Producción</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pl  = $_POST['pl'];
        $pma = $_POST['pma'];
        $pmi = $_POST['pmi'];
        $pj  = $_POST['pj'];
        $pv  = $_POST['pv'];
        $ps  = $_POST['ps'];

        // Producción Total
        $pt = $pl + $pma + $pmi + $pj + $pv + $ps;

        // Promedio
        $pp = $pt / 6;

        echo '<div class="resultado">';
        echo "<p class='info'>📊 Producción Total: <strong>$pt</strong> unidades</p>";
        echo "<p class='info'>📈 Promedio de Producción: <strong>$pp</strong> unidades</p>";

        // Condicional: Incentivo
        if ($pp >= 100) {
            echo "<p class='success'>✅ El operario recibe incentivos (promedio ≥ 100).</p>";
        } else {
            echo "<p class='error'>❌ El operario NO recibe incentivos (promedio < 100).</p>";
        }

        echo '</div>';
    }
    ?>
</body>
</html>