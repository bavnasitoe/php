<?php

$livros = [
    [
        "titulo" => "Dom Casmurro",
        "autor" => "Machado de Assis",
        "ano" => 1989
    ],

    [
        "titulo" => "O Alquimista",
        "autor" => "Paulo Coelho",
        "ano" => 1988
    ],

    [
        "titulo" => "A Revolução dos Bichos",
        "autor" => "George Orwell",
        "ano" => 1945
    ]
];

//lista os livros do array
foreach($livros as $livro){
    echo "Título: {$livro['titulo']}<br>";
    echo "Autor: {$livro['autor']}<br>";
    echo "Ano: {$livro['ano']}<br><br>";
}

//adiciona novo livro ao array
$livros[] = [
    "titulo" => "1984",
    "autor" => "George Orwell",
    "ano" => 1949
];

//lista actualizada dos livros
foreach($livros as $livro){
    echo "Título: {$livro['titulo']}<br>";
    echo "Autor: {$livro['autor']}<br>";
    echo "Ano: {$livro['ano']}<br><br>";
}

?>