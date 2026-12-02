<?php
    
    $produtos = [
        ["id" => 1, "nome" => "Camisa", "stock" => 20, "preco_uni" => 1000],
        ["id" => 2, "nome" => "Calças", "stock" => 50, "preco_uni" => 7000],
        ["id" => 3, "nome" => "Gravatas", "stock" => 100, "preco_uni" => 800],
        ["id" => 4, "nome" => "Sapatos", "stock" => 10, "preco_uni" => 25000],
        ["id" => 5, "nome" => "Meias", "stock" => 100, "preco_uni" => 1400],
        ["id" => 6, "nome" => "Tcherts", "stock" => 80, "preco_uni" => 2000],
        ["id" => 7, "nome" => "Chinelas", "stock" => 50, "preco_uni" => 1200],
        ["id" => 8, "nome" => "Chapeu", "stock" => 20, "preco_uni" => 5000],
    ];

    $produto_pesquisado = strtolower(trim($_GET["pesquisa"] ?? null));
   
    function listarproduto($produtos,$produto_pesquisado){
        
        if (empty($produto_pesquisado) === TRUE){
            return $produtos;
        }else{
            foreach($produtos as $produto){
                
                $produto_nome=strtolower(trim($produto["nome"]));
                $resultado=[];

                if( $produto_nome === $produto_pesquisado){
                    
                    $resultado[] = $produto;
                    
                    return $resultado;

                }else{

                    return $resultado;

                }
            }
            
        }
        

    }

    #cadastrar um novo produto e adicionar no arey

    function adicionar($produtos, $nome, $stock, $preco){

        $produtos[] = [
            "id" => count($produtos) + 1,
            "nome" => $nome,
            "stock" => $stock,
            "preco_uni" => $preco
        ];

        return $produtos;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $nome = trim($_POST["nome"] ?? "");
        $stock = $_POST["stock"] ?? 0;
        $preco = $_POST["preco"] ?? 0;

        if ($nome !== "") {

            $produtos = adicionar(
                $produtos,
                $nome,
                $stock,
                $preco
            );
        }
    }
    #$produtos = adicionar($produtos,$nome,$stock,$preco);
    
    $resultados = listarproduto($produtos,$produto_pesquisado);
?>