<?php
//Modelo para Curso

class Formato {
    private ?int $id;
    private ?string $nome;
    private ?string $edicao;

    //Método para converter o objeto como string
    public function __toString() {
        return $this->nome;
    }

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */ 
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     *
     * @return  self
     */ 
    public function setNome($nome)
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of turno
     */ 
    public function getEdicao()
    {
        return $this->edicao;
    }

    /**
     * Set the value of turno
     *
     * @return  self
     */ 
    public function setEdicao($edicao)
    {
        $this->edicao = $edicao;

        return $this;
    }
}