<?php
//Controller para curso

include_once(__DIR__ . "/../dao/formatoDAO.php");

class formatoController {

    private formatoDAO $formatoDAO;

    public function __construct() {
        $this->formatoDAO = new formatoDAO();        
    }

    public function listar() {
        return $this->formatoDAO->list();
    }
}