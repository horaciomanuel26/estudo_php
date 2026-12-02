<?php require_once 'includes/header.php' ?>

<main class="cartao">
    <?php require_once 'controllers/ProdutosController.php' ?>
  <div class="layout">
    <section class="principal">
      <div class="topo">
        <form action="index.php" method="GET">
          <div class="pesquisar_form">
            <input
            type="search"
            id="pesquisa"
            name="pesquisa"
            placeholder="Pesquisar produto"
            value="<?= htmlspecialchars($produto_pesquisado ?? '') ?>"
            aria-label="Pesquisar produto">
            <button type="submit">Pesquisar</button>
          </div>
        </form>
      </div>

      <div class="tabela-wrap">
        <table>
          <thead>
            <tr>
              <th class="num">#</th>
              <th>Nome</th>
              <th>Stock</th>
              <th>Preço unitário</th>
              <th>Total no stock</th>
              <th>Deletar</th>
            </tr>
          </thead>
          <tbody id="corpo">
                <?php foreach ($resultados as $produto): ?>
                    <tr>
                        <td><?= htmlspecialchars($produto["id"]) ?></td>
                        <td><?= htmlspecialchars($produto["nome"]) ?></td>
                        <td><?= htmlspecialchars($produto["stock"]) ?></td>
                        <td><?= htmlspecialchars($produto["preco_uni"]) ?> Kz</td>
                        <td><?= htmlspecialchars($produto["stock"] * $produto["preco_uni"]) ?> Kz</td>
                        <td><a class="deletar" href="#">deletar</a></td>
                    </tr>
                <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <aside class="lateral">
      <h2>Novo produto</h2>
      <form id="formProduto" autocomplete="off" action="index.php" method="POST">
        <div class="campo">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" required>
        </div>
        <div class="campo">
          <label for="stock">Stock</label>
          <input type="number" id="stock" min="0" step="1" name="stock" required>
        </div>
        <div class="campo">
          <label for="preco">Preço unitário (Kz)</label>
          <input type="number" id="preco" min="0" step="any" name="preco" required>
        </div>
        <p class="total-prev" id="totalPrev">Total no stock: 0 Kz</p>
        <button class="btn-novo" type="submit">Guardar produto</button>
      </form>
    </aside>
  </div>
</main>

<?php require_once 'includes/footer.php' ?>