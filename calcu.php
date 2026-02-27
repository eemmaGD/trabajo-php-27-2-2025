<html>
<body>

<form method="POST" action="">
    <label>Digite su peso en kg:</label>
    <input type="text" name="peso" required>
    <br><br>
    <label>Digite su altura en cm:</label>
    <input type="text" name="altura" required>
    <br><br>
    <input type="submit" value="Calcular IMC">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST['peso']);
    $altura_cm = floatval($_POST['altura']);
    $altura = $altura_cm / 100; 

    if ($altura > 0) {
        $imc = round($peso / ($altura * $altura), 1);

        if ($imc < 18.5) {
            echo "Su Índice de Masa Corporal es de $imc, usted tiene bajo peso.";
        } elseif ($imc >= 18.5 && $imc <= 24.9) {
            echo "Su Índice de Masa Corporal es de $imc, usted tiene peso normal.";
        } elseif ($imc >= 25 && $imc <= 29.9) {
            echo "Su Índice de Masa Corporal es de $imc, usted tiene sobrepeso.";
        } elseif ($imc >= 30) {
            echo "Su Índice de Masa Corporal es de $imc, usted tiene obesidad.";
        } else {
            echo "Error de cálculo.";
        }
    } else {
        echo "Error de calculo; altura no puede ser 0.";
    }
}
?>

</body>
</html>