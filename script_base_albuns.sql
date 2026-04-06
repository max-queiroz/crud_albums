/*
Modelo de base de dados inicial para a implementação do CRUD Alunos
*/

/* TABELA formatos */
CREATE TABLE formatos ( 
  id int AUTO_INCREMENT NOT NULL, 
  nome varchar(15) NOT NULL,
  sigla varchar(2) NOT NULL, /* CD = CD, LP = Vinil, K7 = Cassete, O = Outro */
  CONSTRAINT pk_formatos PRIMARY KEY (id) 
);

/* INSERTs formatos */
INSERT INTO formatos (nome, sigla) VALUES ('CD', 'CD');
INSERT INTO formatos (nome, sigla) VALUES ('Vinil', 'LP');
INSERT INTO formatos (nome, sigla) VALUES ('Fita Cassete', 'K7');
INSERT INTO formatos (nome, sigla) VALUES ('Outro', 'O');


/* TABELA albums */
CREATE TABLE albums (
  id int AUTO_INCREMENT NOT NULL, 
  nome varchar(70) NOT NULL, 
  artista varchar(70) NOT NULL,
  ano int NOT NULL,
  edicao varchar(1) NOT NULL, /* N= Nacional, I = Importada */
  id_formato int NOT NULL, 
  CONSTRAINT pk_albums PRIMARY KEY (id)
);
ALTER TABLE albums ADD CONSTRAINT fk_formato FOREIGN KEY (id_formato) REFERENCES formatos (id);
