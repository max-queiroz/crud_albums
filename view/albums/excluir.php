<?php
//View para excluir albums
include_once(__DIR__ . "/../../controller/AlbumController.php");
require_once("../../util/auth.php");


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

//print_r($album);

//Excluir o album
$albumCont->excluirPorId($album->getId());

//Redireciona para o listar
header("location: listar.php");
