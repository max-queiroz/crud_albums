<?php 
include_once(__DIR__ . "/../../controller/AlbumController.php");
require_once("../../util/auth.php");

//Carrega a lista de albums
$albumCont = new AlbumController();
$albums = $albumCont->listar();
//print_r($albums);
?>
<?php 
    include_once(__DIR__ . "/../include/header.php");
?>    

<h3 class="text-center">Listagem de Álbuns</h3>

<div class="text-center">
    <a class="btn btn-success" href="inserir.php">Inserir</a>
</div>

<table class="table table-striped table-hover mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Artista</th>
            <th>Ano</th>
            <th>Edição</th>
            <th>Formato</th>
            <th></th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($albums as $a): ?>
            <tr>
                <td><?= $a->getId() ?></td>
                <td><?= $a->getNome() ?></td>
                <td><?= $a->getArtista() ?></td>
                <td><?= $a->getAno() ?></td>
                <td><?= $a->getEdicaoDesc() ?></td>
                <td><?= $a->getFormato() ?></td>
                <td>
                    <a href="alterar.php?id=<?= $a->getId() ?>">
                        <img src="../../img/btn_editar.png" >
                    </a>
                </td>
                <td>
                    <a href="excluir.php?id=<?= $a->getId() ?>"
                        onclick="return confirm('Confirma a exclusão?')"; >
                        <img src="../../img/btn_excluir.png" >
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>

<?php 
    include_once(__DIR__ . "/../include/footer.php");
?>    