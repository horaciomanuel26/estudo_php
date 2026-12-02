<?php require_once 'includes/header.php' ?>

<?php
    $nome = "Horacio Manuel";
    $profissao = "Desenvolvedor Web";
    $experiencia = "Mais de 30 anos de experiência em desenvolvimento de software.";
    $inicio=2020;

    function calcularanodeesperiencia($nome,$inicio){
        
        $anoatual= date('Y');
        $anoExperiencia= $anoatual-$inicio;
        $resposta="O Sr. $nome comessou a careira em $inicio, assim tendo pelomenos $anoExperiencia anos de esperiencia.";
        
        return $resposta;
    };
    $resposta=calcularanodeesperiencia($nome,$inicio);
?>
<main>
    <h1><?= htmlspecialchars($nome) ?></h1>
    <p>
        <b>Profissão:</b>
        <?= htmlspecialchars($profissao) ?>
    </p>
    <p>
        <b>Experiência:</b>
        <?= htmlspecialchars($resposta) ?>
    </p>
</main>

<?php require_once 'includes/footer.php' ?>