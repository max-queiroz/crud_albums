<?php if (isset($_GET['erro'])): ?>
  <div class="alert alert-danger">
    Álbum já cadastrado!
  </div>
<?php endif; ?>
<?php

include_once(__DIR__ . "/../../model/Album.php");
include_once(__DIR__ . "/../../model/Formato.php");
include_once(__DIR__ . "/../../controller/AlbumController.php");
require_once("../../util/auth.php");



$msgErros = "";
$album = null;

if(isset($_POST['submetido'])) {
    //Captura o valor dos inputs do formulário
    $nome = trim($_POST['nome']);
    $artista = trim($_POST['artista']);
    $ano = is_numeric($_POST['ano']) ? $_POST['ano'] : NULL;
    $edicao = trim($_POST['edicao']);
    $idFormato = is_numeric($_POST['formato']) ? $_POST['formato'] : NULL;

    //Criar um objeto album
    $album = new Album();
    $album->setNome($nome);
    $album->setArtista($artista);
    $album->setAno($ano);
    $album->setEdicao($edicao);
    if($idFormato) {
        $formato = new Formato();
        $formato->setId($idFormato);
        $album->setFormato($formato);
    }
    //print_r($album);

    //Chamar o controller para inserir o album (persistir o objeto)
    $albumCont = new AlbumController();
    $erros = $albumCont->inserir($album);

    //Caso não tenha erros, redirecionar para o listagem
    if(! $erros) {
        header("location: listar.php");
        exit;
    }

    //Exibir os erros para o usuário
    //print_r($erros);
    $msgErros = implode("<br>", $erros);
}


include_once(__DIR__ . "/form.php");