<?php
require_once(__DIR__ . "/../../util/config.php");
include(__DIR__ . "/../include/header.php");
?>

<div class="container mt-5">

  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card">
        <div class="card-body">

          <h4 class="text-center mb-4">Cadastro</h4>

          <form action="salvar.php" method="POST">

            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

            <input type="password" name="senha" class="form-control mb-3" placeholder="Senha" required>

            <button class="btn btn-success w-100 mb-2">Cadastrar</button>

          </form>

          <div class="text-center mt-3">
            <a href="login.php">Já tem conta? Entrar</a>
          </div>

        </div>
      </div>

    </div>
  </div>

</div>

<?php include(__DIR__ . "/../include/footer.php"); ?>