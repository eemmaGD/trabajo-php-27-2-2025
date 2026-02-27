<html>
    <body>
        
    <?php
    
    echo "CALCULADORA DE EDAD:";
    $siete = 2555; //días
    $edad = 16;
    $dias = $edad * 365;
    $semanas = round($dias / 7);
    $horas = $dias * 24;
    $minutos = $horas * 60;
    $segundos = $minutos * 60;
    $horasuwu = round($dias - $siete) * 3;

    echo "<br>";
    echo " Usted a vivido aproximadamente:";
    echo "<br>";

    echo "* $horasuwu horas en pantalla.";
    echo "<br>";

    echo "* $semanas semanas.";
    echo "<br>";

    echo "* $dias días.";
    echo "<br>";

    echo "* $horas horas.";
    echo "<br>";

    echo "* $minutos minutos";
    echo "<br>";

    echo "* $segundos segundos.";
    echo "<br>";
    ?>
    </body>
</html>