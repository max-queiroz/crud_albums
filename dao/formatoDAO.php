<?php
//DAO para formato

include_once(__DIR__ . "/../util/Connection.php");
include_once(__DIR__ . "/../model/Formato.php");

class FormatoDAO {

    public function list() {
        $conn = Connection::getConnection();

        $sql = "SELECT * FROM formatos ORDER BY id";
        $stm = $conn->prepare($sql);
        $stm->execute();
        $result = $stm->fetchAll();
        
        $formatos = $this->mapDBToObject($result);
        return $formatos;
    }

    private function mapDBToObject($result) {
        $formatos = array();
        foreach($result as $reg) {
            $formato = new Formato();
            $formato->setId($reg['id'])
                ->setNome($reg['nome']);
            array_push($formatos, $formato);
        }

        return $formatos;
    }

}