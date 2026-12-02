<?php
       $programadores = [
        [
            "id" => 1,
            "nome" => "Horacio",
            "profissao" => "Desenvolvedor Web",
            "experiencia" => 5
        ],
        [
            "id" => 2,
            "nome" => "Carlos",
            "profissao" => "Designer",
            "experiencia" => 3
        ],
        [
            "id" => 3,
            "nome" => "Manuel",
            "profissao" => "Programador PHP",
            "experiencia" => 2
        ],
        [
            "id" => 4,
            "nome" => "Manuel",
            "profissao" => "Programador PHP",
            "experiencia" => 2
        ]
    ];
    $total=count($programadores);


    $usuario = $_GET["nome"] ?? null;

    function pesquisarProgramador($usuario,$programadores){
        
        $usuario = strtolower(trim($usuario));
        
        foreach ($programadores as $programador){
            
            $nomeprogramador = strtolower(trim($programador['nome']));
            
            if ($usuario === $nomeprogramador){
            
                return $programador;

            }

        }
        return "Usuario não encontrado";
        
    }
    
    $resultado= pesquisarProgramador($usuario,$programadores);
?>