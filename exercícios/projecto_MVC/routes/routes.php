<?php 

use App\Controllers\EstudanteController;

return[
  '/' => [EstudanteController::class, 'index'],
  '/estudantes' => [EstudanteController::class, 'index'],
  '/estudantes/create' => [EstudanteController::class, 'create'],
  '/estudantes/update' => [EstudanteController::class, 'update'],
  '/estudantes/delete' => [EstudanteController::class, 'delete'],

];