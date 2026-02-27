<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>frases</title>
    
</head>
<body>
    <?php
     echo "Calificador de frases <br><br>";
     $frase = "me gusta calderon uwu sigma fortnite amorcito precioso te mando un besito y me gustan mucho las mandarinas.
";
     $Nivelcringe = 0;
     $Nivelcursi =0;
     $Nivelrandom=0;

    $cringe = [
    "uwu",
    "oniichan",
    "tilín",
    "dramático",
    "potaxie",
    "basado",
    "edgy",
    "simp",
    "neni",
    "tóxico",
    "cringe",
    "fanboy"
];

$cursi = [
    "corazoncito",
    "amorcito",
    "cariñito",
    "princesita",
    "bomboncito",
    "osito",
    "besito",
    "estrellita",
    "querubín",
    "melosidad",
    "encantito",
    "chiquitín",
    "susurro",
    "angelito",

];

$random = [
    "ornitorrinco",
    "croqueta",
    "tornillo",
    "mandarina",
    "lombriz",
    "galleta",
    "zanahoria",
    "alcachofa",
    "ñame",
    "canguro",
    "trébol",
    "búho",
    "helio",
    "fortnite"
];

 foreach($cringe as $palabra){
    if(str_contains($frase, $palabra)){
        $Nivelcringe = $Nivelcringe + 15;
    }
 }

 echo "tu nivel de cringe es de " . $Nivelcringe;


 foreach($cursi as $palabra){
    if(str_contains($frase, $palabra)){
        $Nivelcursi = $Nivelcursi + 15;
    }
 }

 echo " <br><hr> tu nivel de cursi es de " . $Nivelcursi;

 foreach($random as $palabra){
    if(str_contains($frase, $palabra)){
        $Nivelrandom = $Nivelrandom + 15;
    }
 }

 echo " <br><hr> tu nivel de random es de " . $Nivelcursi;
    ?>
    </body>
</html>