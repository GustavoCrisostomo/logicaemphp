<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operadores </title>
</head>

<body>
    <h1>Operadores</h1>


    <?php

    //operadores artméticos
    $a = 5;
    $b = 3;

    $soma = $a + $b;
    $subtracao = 4 - 2;
    $multiplicacao = 4 * 3;
    $potenciacao = 2 ** 2;
    $divisao = $a / $b;
    $restodivisao = $a % $b;

    echo "Resutado da soma é $soma <br>";
    echo "Resutado da subtração  é $subtracao <br>";
    echo "Resutado da multiplicação é $multiplicacao <br>";
    echo "Resutado da potenciação é $potenciacao <br>";
    echo "Resutado da soma é $soma <br>";
    echo "Resutado da divisão é $divisao <br>";
    echo "Resutado da resto da divisão  de $a e $b é $restodivisao <br>";

    //OPERADORES DE ATRIBUIÇÃO

    $rua = "Rua Amador Bueno";
    $rua .= "na Cidade de São Paulo"; // .= REPRESENTA CONCATENAÇÃO

    $preco = 2.45;
    $preco += 2.30;
    $preco -= 1.30;

    // fORMATA O NÚMERO USAR VÍRGULA COMO SEPARADOR DECIMAL 

    $preco_formatado = number_format($preco, 2, ',', '.');

    //exibe o resultado 

    echo "$rua, <br> preço R$ $preco_formatado <br>";

    //OPERADORES DE COMPARAÇÃO 
    $c = 10;
    $d = "10";

    echo " <br> <h1> comparação de igualdade </h1>";

    echo ($c == $d) ? "São iguais." : "Não são iguais.";

    echo "<br>"; // pulando linha

    echo ($c === $d) ? "São estritamente iguais." : "Não são estritamente iguais.";
    echo "<br> <h1> comparação de diferença </h1>"; // título com H1
    echo ($c != $d) ? "são diferentes." : "não são diferentes.";

    echo "<br>";

    echo ($c !== $d) ? " são estritamentes diferentes" : "não são estritamentes diferentes";


    $teste = false;
    echo "<br> <h1> negação </h1>";
    echo (!$teste) ? "é verdadeiro." : " é falso.";

    $e = 5;
    $f = 3;

    echo "<br> <h1> Maior que e Menor que </h1>";

    echo ($e > $f) ? "E é maior que F." : "E não é maior que F.";
    echo "<br>";
    echo ($e < $f) ? "E é menor que F." : "E não é menor que F.";


    $h = 4;
    $i = 4;
    $j = 2;

    echo " <br> <h1> Maior ou igual a, Menor e igual a </h1>";

    echo($h >= $i) ? "H é maior ou igual a I" : " H NÃO É MAIOR OU IGUAL A I"; 

    echo "<br>";

    echo ($i<=$j) ? "I é menor ou igual a J " :  " I não é menor ou igual a j";


    ?>


</body>

</html>