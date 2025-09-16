<?php 

//var_dump($_SERVER);
//Exempo para usar 
// docker build -t meu_php .
// docker compose up --build 
// acessar http://localhost:8080 no navegador

try {
    $dsn = "mysql:host=meu-servidor-mysql;dbname=minha_app";
    $cnn = new PDO($dsn, "root", "root");

    $teste = $cnn->query("show variables");

    while ($row = $teste->fetch()) 
        echo "<p>Name: {$row[0]} : {$row[1]}</p>";
    
}catch (Exception $e){
    echo "Erro: ".$e->getMessage();

}