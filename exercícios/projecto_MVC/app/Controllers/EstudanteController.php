<?php
namespace App\Controllers;

use App\Models\Estudante;

class EstudanteController
{
    public function index()
    {
        $estudantes = Estudante::getAll();
        if (empty($estudantes)) {
            error_log("Nenhum estudante encontrado.");
        }
        require_once __DIR__ . '/../Views/estudantes/index.php';
    }

    public function create()
    {
        include __DIR__ . '/../Views/estudantes/create.php';
    }

    public function read($id)
    {
        $estudante = Estudante::getById($id);
        if (!$estudante) {
            error_log("Estudante com ID {$id} não encontrado.");
        }
        require __DIR__ . '/../Views/estudantes/read.php';
    }

    public function update($id, $data)
    {
        Estudante::update($id, $data);
        header("Location: /estudantes");
        exit; 
    }

    public function delete($id)
    {
        Estudante::delete($id);
        header("Location: /estudantes");
        exit; 
    }
}
