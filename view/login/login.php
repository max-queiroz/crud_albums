<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include(__DIR__ . "/../include/header.php"); ?>



<div class="container mt-5">

  <div class="row justify-content-center">
    <div class="col-md-4">

      <div class="card">
        <div class="card-body">

          <h4 class="text-center mb-3">Login</h4>

          <form action="autenticar.php" method="POST">
            <input type="email" name="email" class="form-control mb-2" placeholder="Email">
            <input type="password" name="senha" class="form-control mb-3" placeholder="Senha">
            <button class="btn btn-primary w-100">Entrar</button>
            <div class="text-center mt-3">
              <a href="cadastro.php" class="btn btn-outline-secondary w-100">
                Não tem conta? Cadastre-se
              </a>
            </div>
          </form>

        </div>
      </div>

    </div>
  </div>

</div>

<?php include(__DIR__ . "/../include/footer.php"); ?>