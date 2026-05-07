<?php
return([
    "host" => "localhost",
    "user" => "root",
    "password" => "",
    "dataBase" => "a_gestor_notas",
    "pdoOptions" => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
]);
?>