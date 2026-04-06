<?php
//Modelo para Aluno

include_once(__DIR__ . "/Formato.php");

class Album {

    private ?int $id;
    private ?string $nome; 
    private ?string $artista;
    private ?int $ano;
    private ?string $edicao;
    private ?Formato $formato;

    //Construtor da classe
    public function __construct() {
        $this->id = 0;
        $this->formato = null;        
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
     * Get the value of idade
     */ 
    public function getArtista()
    {
        return $this->artista;
    }

    /**
     * Set the value of idade
     *
     * @return  self
     */ 
    public function setArtista($artista)
    {
        $this->artista = $artista;

        return $this;
    }

    /**
     * Get the value of estrangeiro
     */ 
    public function getEdicao()
    {
        return $this->edicao;
    }

    public function getEdicaoDesc() {
        if($this->edicao == 'N')
            return "Nacional";
        elseif($this->edicao == "I") 
            return "Importada";

        return "";
    }

    /**
     * Set the value of edicao
     *
     * @return  self
     */ 
    public function setEdicao($edicao)
    {
        $this->edicao = $edicao;

        return $this;
    }

    /**
     * Get the value of formato
     */ 
    public function getFormato()
    {
        return $this->formato;
    }

    /**
     * Set the value of formato
     *
     * @return  self
     */ 
    public function setFormato($formato)
    {
        $this->formato = $formato;

        return $this;
    }

    /**
     * Get the value of ano
     */ 
    public function getAno()
    {
        return $this->ano;
    }

    /**
     * Set the value of ano
     *
     * @return  self
     */ 
    public function setAno($ano)
    {
        $this->ano = $ano;

        return $this;
    }
}