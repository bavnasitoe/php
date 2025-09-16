<?php

namespace App;

use PDO;
use PDOException;

class Database
{
    private static $connection;

    public static function getConnection()
    {
        if (!self::$connection) {
            $host = "localhost";
            $username = "root";
            $dbname = "universidade";
            $password = "";

            try{
                self::$connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
            } catch(PDOException $e){
                die("Erro na conexão: ". $e->getMessage());
            }
        }

        return self::$connection;
    }
}


/*try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexão bem-sucedida ao banco de dados";
} catch (PDOException $e) {
    echo "Falha na conexão" . $e->getMessage();
}
*/