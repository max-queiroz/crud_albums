<?php
//Controller para o modelo de Album


include_once(__DIR__ . "/../dao/albumDAO.php");
include_once(__DIR__ . "/../model/Album.php");
include_once(__DIR__ . "/../service/albumService.php");



 class albumController {

    private albumDAO $albumDAO;
    private albumService $albumService;

    public function __construct(){
        $this->albumDAO = new albumDAO();
        $this->albumService = new albumService();
        
    }

    public function listar(){
        return  $this->albumDAO->list();

    }

    public function inserir (Album $album){
        $erros = $this->albumService->validarDados($album);
        if($erros)
            return $erros;


        $this->albumDAO->insert($album);
        return array();
        
    }

    public function alterar(Album $album) {
        $erros = $this->albumService->validarDados($album);
        if($erros)
            return $erros;

        $this->albumDAO->update($album);
        return array();
    }



public function buscarPorId(int $idAlbum) {
     return $this->albumDAO->findById($idAlbum);

}

public function excluirPorId(int $idAlbum) {
     $this->albumDAO->deleteById($idAlbum);

}



 }



?>