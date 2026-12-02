
<?php require_once 'includes/header.php' ?>
<main class="container">
    
    <?php require_once 'controllers/ProgramadoresController.php' ?>
    
    <style>
        .tabela-programadores {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
        }

        .tabela-programadores th,
        .tabela-programadores td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .tabela-programadores thead {
            background: #222;
            color: #fff;
        }

        .tabela-programadores tbody tr:hover {
            background: #f5f5f5;
        }

        .tabela-programadores tbody tr:last-child td {
            border-bottom: none;
        }
        .total{
            margin: 15px;
        }
    </style>

    <h1>Lista dos Programadores</h1>

    <form action="programadores.php" method="GET">

        <input
            type="text"
            name="nome"
            placeholder="Introduza o nome do programador"
            value="<?= htmlspecialchars($usuario ?? '') ?>"
        >

        <button type="submit">Pesquisar</button>

    </form>
    <br>
    <table class="tabela-programadores">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Profissão</th>
                <th>Experiência</th>
            </tr>
        </thead>

        <tbody>
            <?php if ($usuario === null || trim($usuario) === ''): ?>
                <?php foreach ($programadores as $programador): ?>
                    <tr>
                        <td><?= htmlspecialchars($programador["id"]) ?></td>
                        <td><?= htmlspecialchars($programador["nome"]) ?></td>
                        <td><?= htmlspecialchars($programador["profissao"]) ?></td>
                        <td><?= htmlspecialchars($programador["experiencia"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php elseif ($resultado !== null): ?>
                <tr>
                    <td><?= htmlspecialchars($resultado["id"]) ?></td>
                    <td><?= htmlspecialchars($resultado["nome"]) ?></td>
                    <td><?= htmlspecialchars($resultado["profissao"]) ?></td>
                    <td><?= htmlspecialchars($resultado["experiencia"]) ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="4">Programador <?= $usuario?> , não encontrado!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <br>
    <b class="total">total de programadores:<?= $total?></b>
</main>

<?php require_once 'includes/footer.php' ?>
