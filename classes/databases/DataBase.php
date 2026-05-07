<?php

class ClassDataBase{
    
    private PDO $pdo;
    
    public function __construct(array $dbConfig){
        
        $dsn = "mysql:host={$config['host']};dbname={$config['dataBase']}";
        $this->pdo=new PDO($dsn,$config['user'],$config['password'],$config['pdoOptions']);

    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}

?>