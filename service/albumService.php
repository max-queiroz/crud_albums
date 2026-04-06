<?php

include_once(__DIR__ . "/../model/Album.php");
include_once(__DIR__ . "/../dao/albumDAO.php");

class AlbumService {

    private AlbumDAO $albumDAO;

    public function __construct() {
        $this->albumDAO = new AlbumDAO();        
    }

    public function validarDados(Album $album) {
        $erros = array();

        //Validação do campo nome
        if(! $album->getNome())
            array_push($erros, "Informe o nome!");
        else {
            //Validar se um album com o mesmo nome já foi cadastrado
            $albumMesmoNome = $this->albumDAO->findByNome($album->getNome());
            if($albumMesmoNome && $albumMesmoNome->getId() != $album->getId())
                array_push($erros, "Um álbum com este nome já foi cadastrado!");

        }

        if(! $album->getArtista())
        array_push($erros, "Informe o nome do artista/banda!");

        //Validação do campo ano
            $ano = $album->getAno();
            $anoAtual = date("Y");

            if (! $ano)
                array_push($erros, "Informe o ano!");
            else if (!is_numeric($ano))
                array_push($erros, "Ano inválido!");
            else if ($ano < 1900 || $ano > $anoAtual)
                array_push($erros, "Informe um álbum entre 1900 e " . $anoAtual);

        //Validação do campo Edição 
        if(! $album->getEdicao())
            array_push($erros, "Informe se o álbum é Edição nacional ou importada!");

        //Validação do campo formato
        if(! $album->getFormato())
            array_push($erros, "Informe o formato!");

        return $erros;
    }

}