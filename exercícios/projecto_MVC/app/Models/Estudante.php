<?php
namespace App\Models;

use App\Database;
use PDO;

class Estudante
{
    public static function getAll()
    {
        $conn = Database::getConnection();
        $stmt = $conn->query("SELECT * FROM Estudantes");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$result) {
            error_log("Nenhum estudante encontrado.");
        }

        return $result;
    }

    public static function getById($id)
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT * FROM Estudantes WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("INSERT INTO Estudantes (nome, email, idade) VALUES (:nome, :email, :idade)");
        $stmt->bindValue(':nome', $data['nome']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':idade', $data['idade']);
        $stmt->execute();
    }

    public static function update($id, $data)
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("UPDATE Estudantes SET nome = :nome, email = :email, idade = :idade WHERE id = :id");
        $stmt->bindValue(':nome', $data['nome']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':idade', $data['idade']);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    public static function delete($id)
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("DELETE FROM Estudantes WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }
}
