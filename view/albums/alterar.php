<?php
//View para alterar um album

include_once(__DIR__ . "/../../controller/AlbumController.php");
include_once(__DIR__ . "/../../model/Album.php");
require_once("../../util/auth.php");


$msgErros = "";
$album = null;

if(isset($_POST['submetido'])) {
    //Salvar o registro com as alterações

    //Captura o valor dos inputs do formulário
    $idAlbum = $_POST['id_album'];
    print($idAlbum);
    $nome = trim($_POST['nome']);
    $artista = trim($_POST['artista']);
    $ano = is_numeric($_POST['ano']) ? $_POST['ano'] : NULL;
    $edicao = trim($_POST['edicao']);
    $idFormato = is_numeric($_POST['formato']) ? $_POST['formato'] : NULL;

    //Criar um objeto album
    $album = new Album();
    $album->setId($idAlbum);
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

    //Chamar o controller para atualizar o album (persistir o objeto)
    $albumCont = new AlbumController();
    $erros = $albumCont->alterar($album);

    //Caso não tenha erros, redirecionar para o listagem
    if(! $erros) {
        header("location: listar.php");
        exit;
    }

    //Exibir os erros para o usuário
    //print_r($erros);
    $msgErros = implode("<br>", $erros);

} else {
    //Recebe o ID do album por parâmetro GET
    $idAlbum = 0;
    if(isset($_GET['id']))
        $idAlbum = $_GET['id'];


    //Validar se o album com o ID recebido existe
    $albumCont = new AlbumController();
    $album = $albumCont->buscarPorId($idAlbum);

    //Verifica se o album foi encontrado
    if(! $album) {
        echo "Album não encontrado!<br>";
        echo "<a href='listar.php'>Voltar</a>";
        exit;
    }
}

//print_r($album);

include_once(__DIR__ . "/form.php");