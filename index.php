<?php

//require_once(__DIR__ . "/util/Connection.php");

//$conn = Connection::getConnection();
//print_r($conn);

//echo "<br>";
//echo __DIR__;
require_once("util/auth.php");
include_once(__DIR__  . "/view/include/header.php");


?>





<div class="row mt-3 justify-content-center">
  <div class="col-3">
    <div class="card text-center">
      <img class="card-image-top mx-auto" 
        src="<?= BASE_URL . "/img/vinyl.png" ?>" 
        style="max-width: 200px; height: auto;" />
      <div class="card-body">
        <h5 class="card-title">Discografias</h5>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <a href="<?= BASE_URL . "/view/albums/listar.php" ?>" 
            class="card-link">
            Listagem de álbuns musicais</a>
        </li>
      </ul>
    </div>
  </div>
</div>

<?php include_once(__DIR__  . "/view/include/footer.php") ?>