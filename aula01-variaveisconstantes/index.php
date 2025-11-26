<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu primiero php</title>
</head>

<body>

    <h2>

    <?php 
    echo "Meu primeiro PHP \u{1F600} ";

    //quebra de linha antes do proximo echo
    echo "<br> <br>";


    // variáveis
    $nome = "Ana";
    $sobrenome = "Cunha";
    
    // variável pode ser mudada
    $nome = "Ana Claudia";
    echo "Seja bem-vinda, $nome $sobrenome";
    echo "<br> <br>";

     // declarando um constante (const)
    const time = "Palmeiras";

    echo "Meu time de futebol é " . time;
    echo "<br> <br>"; //quebra de linha
    echo "seja bem-vinda, $nome $sobrenome seu time é " .time;
    echo "<br> <br>";

    // tipo de dados
    $sobrenome2="Santos"; //string
    $idade= 45; // int
    $peso = 85.7; // float
    $casado = false; // booleano

    echo"$sobrenome2 $idade $peso";
    //métado 1: Usando var_dump para exbir  o valor do booleano
    var_dump($casado);

    //Métado 2: Usando uma conversão para sring
    echo ($casado ? "Casado": "Não é casado");
    echo "<br> <br>";


    //tipo de primitivos

    var_dump($sobrenome);
    echo "<br>";
    var_dump($idade);
    echo "<br>";
    var_dump($peso);
     echo "<br>";


     // contante e variavel dentro de outra variavel (concatenação)
     $frase = "Meu time de futebol é " .time;
     $frase2 = "Meu nome é $nome meu sobrenome é $sobrenome";

     echo($frase);
     echo "<br>";
     echo($frase2);


?>
    </H2>


</body>

</html>