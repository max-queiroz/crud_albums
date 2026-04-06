<?php
include_once(__DIR__ . "/../../util/config.php");


?>
<nav class="navbar navbar-expand-md navbar-dark bg-secondary">
    <a class="navbar-brand offset-md-auto" href="#">Welcome to Max's Musical Catalog!</a>


    <button class="navbar-toggler" type="button" 
        data-toggle="collapse" data-target="#navSite">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navSite">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>">Home</a>
            </li>
            <li class="nav-item dropdown">
                    <a class="nav-link" href="<?= BASE_URL . "/view/albums/listar.php" ?>">Albums</a>

            </li>
            <li class="nav-item dropdown">
                    <a class="nav-link" href="<?= BASE_URL . "/view/login/sair.php" ?>">Sair</a>
            </li>
        </ul>
    </div>
</nav>