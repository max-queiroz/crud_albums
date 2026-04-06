<?php
//classe DAO para Album



include_once(__DIR__ . "/../util/Connection.php");
include_once(__DIR__ . "/../model/Album.php");

class albumDAO{

    public function list(){
        $conn = Connection::getConnection();

        $sql = "SELECT a.*, f.nome AS nome_formato FROM albums a" . 
               " JOIN formatos f ON (f.id = a.id_formato)";
        $stm = $conn->prepare($sql);
        $stm->execute();
        $result = $stm->fetchAll();
        return $this->mapDBToObject($result);
    }







    public function findById(int $idAlbum){
        $conn = Connection::getConnection();



        $sql = "SELECT a.*, f.nome AS nome_formato FROM albums a" . 
               " JOIN formatos f ON (f.id = a.id_formato)" . 
               " WHERE a.id = ?" . 
               "ORDER BY a.nome";

        $stm = $conn->prepare($sql);
        $stm->execute(array($idAlbum));
        $result = $stm->fetchAll();
        $albums =  $this->mapDBToObject($result);
         if($albums) 
            return $albums[0];
        else
            return null;

    }
    public function findByNome(string $nomeAlbum) {
        $conn = Connection::getConnection();

        $sql = "SELECT a.*, f.nome AS nome_formato" . 
               " FROM albums a" . 
               " JOIN formatos f ON (f.id = a.id_formato)" . 
               " WHERE a.nome = ?" .
               " ORDER BY a.nome";
               
        $stm = $conn->prepare($sql);
        $stm->execute(array($nomeAlbum));
        $result = $stm->fetchAll();
        
        $alunos = $this->mapDBToObject($result);
        if($alunos)
            return $alunos[0];
        else
            return null;
    }




    public function update(Album $album) {
        $conn = Connection::getConnection();

        $sql = "UPDATE albums SET nome = ?, artista = ?," . 
                     " ano = ?, edicao = ?, id_Formato = ?" . 
                " WHERE id = ?";
        $stm = $conn->prepare($sql);
        $stm->execute(array($album->getNome(), $album->getArtista(),
                            $album->getAno(), 
                            $album->getEdicao(), 
                            $album->getFormato()->getId(), 
                            $album->getId()));
    }



    public function deleteById(int $idAlbum){
        $conn = Connection::getConnection();

        $sql = "DELETE FROM albums WHERE id =?";
        $stm = $conn->prepare($sql);
        $stm->execute(array($idAlbum));

    }



    public function insert (Album $album){
        $conn = Connection::getConnection();
        $sql = "INSERT INTO albums (nome, artista, ano, edicao, id_formato)"
           .  "VALUES (?, ?, ?, ?, ?)" ;
        $stm = $conn->prepare($sql);
        $stm->execute(array($album->getNome(), $album->getArtista(), $album->getAno(), 
                            $album->getEdicao(), 
                            $album->getFormato()->getId()));
    }


    private function mapDBToObject(array $result){
        $albums = array();
        foreach($result as $reg) {
            $album = new Album();
            $album->setId($reg['id']);
            $album->setNome($reg['nome']);
            $album->setArtista($reg['artista']);
            $album->setAno($reg['ano']);
            $album->setEdicao($reg['edicao']);

            $formato = new Formato();
            $formato->setId($reg['id_formato']);
            $formato->setNome($reg['nome_formato']);
            $album->setFormato($formato);

            array_push($albums, $album);
        }

        return $albums;

    }

}



?>