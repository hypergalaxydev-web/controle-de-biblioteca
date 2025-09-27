PRAGMA foreign_keys=OFF; 

CREATE TABLE assunto( 
      id  INTEGER    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE autor( 
      id  INTEGER    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE categoria( 
      id  INTEGER    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE cidade( 
      id  INTEGER    , 
      nome varchar  (100)   NOT NULL  , 
      estado_id int   NOT NULL  , 
 PRIMARY KEY (id),
FOREIGN KEY(estado_id) REFERENCES estado(id)) ; 

CREATE TABLE classificacao( 
      id  INTEGER    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE colecao( 
      id  INTEGER    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE editora( 
      id  INTEGER    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado( 
      id  INTEGER    NOT NULL  , 
      nome varchar  (100)   NOT NULL  , 
      sigla char  (2)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado_item( 
      id  INTEGER    , 
      descricao varchar  (100)   NOT NULL  , 
      etapa_cadastro char  (1)     DEFAULT 'F', 
      ordem int   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE evento( 
      id  INTEGER    NOT NULL  , 
      titulo text   NOT NULL  , 
      conteudo text   NOT NULL  , 
      inicio datetime   NOT NULL  , 
      fim datetime   NOT NULL  , 
      cor text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item( 
      id  INTEGER    , 
      livro_id int   NOT NULL  , 
      estado_id int   NOT NULL  , 
      barcode varchar  (100)   NOT NULL  , 
      dt_aquisicao date   NOT NULL  , 
      custo double   NOT NULL    DEFAULT 0, 
      notas varchar  (100)   , 
 PRIMARY KEY (id),
FOREIGN KEY(livro_id) REFERENCES livro(id),
FOREIGN KEY(estado_id) REFERENCES estado_item(id)) ; 

CREATE TABLE item_retirada( 
      id  INTEGER    NOT NULL  , 
      item_id int   NOT NULL  , 
      retirada_id int   NOT NULL  , 
      dt_devolucao date   , 
      ano_devolucao text   , 
      mes_devolucao text   , 
      ano_mes_devolucao text   , 
 PRIMARY KEY (id),
FOREIGN KEY(item_id) REFERENCES item(id),
FOREIGN KEY(retirada_id) REFERENCES retirada(id)) ; 

CREATE TABLE livro( 
      id  INTEGER    , 
      titulo varchar  (100)   NOT NULL  , 
      isbn varchar  (100)   NOT NULL  , 
      colecao_id int   NOT NULL  , 
      autor_id int   NOT NULL  , 
      numero_chamada varchar  (100)   , 
      edicao varchar  (100)   NOT NULL  , 
      volume varchar  (100)   , 
      classificacao_id int   NOT NULL  , 
      editora_id int   NOT NULL  , 
      publicacao_local varchar  (100)   , 
      publicacao_data date   NOT NULL  , 
      resumo text   , 
      notas text   , 
 PRIMARY KEY (id),
FOREIGN KEY(colecao_id) REFERENCES colecao(id),
FOREIGN KEY(autor_id) REFERENCES autor(id),
FOREIGN KEY(classificacao_id) REFERENCES classificacao(id),
FOREIGN KEY(editora_id) REFERENCES editora(id)) ; 

CREATE TABLE livro_assunto( 
      id  INTEGER    , 
      livro_id int   NOT NULL  , 
      assunto_id int   NOT NULL  , 
 PRIMARY KEY (id),
FOREIGN KEY(livro_id) REFERENCES livro(id),
FOREIGN KEY(assunto_id) REFERENCES assunto(id)) ; 

CREATE TABLE livro_autor( 
      id  INTEGER    , 
      livro_id int   NOT NULL  , 
      autor_id int   , 
 PRIMARY KEY (id),
FOREIGN KEY(livro_id) REFERENCES livro(id),
FOREIGN KEY(autor_id) REFERENCES autor(id)) ; 

CREATE TABLE retirada( 
      id  INTEGER    , 
      usuario_id int   NOT NULL  , 
      dt_emprestimo date   NOT NULL  , 
      dt_vencimento date   NOT NULL  , 
      ano_emprestimo text   , 
      mes_emprestimo text   , 
      ano_mes_emprestimo text   , 
      ano_vencimento text   , 
      mes_vencimento text   , 
      ano_mes_vencimento text   , 
 PRIMARY KEY (id),
FOREIGN KEY(usuario_id) REFERENCES usuario(id)) ; 

CREATE TABLE template( 
      id  INTEGER    NOT NULL  , 
      assunto text   NOT NULL  , 
      corpo text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE usuario( 
      id  INTEGER    , 
      nome varchar  (100)   NOT NULL  , 
      dt_nascimento date   , 
      endereco varchar  (100)   NOT NULL  , 
      cidade_id int   , 
      telefone varchar  (100)   NOT NULL  , 
      email varchar  (100)   NOT NULL  , 
      login varchar  (100)   NOT NULL  , 
      password varchar  (100)   , 
      categoria_id int   NOT NULL  , 
      dt_registro date   , 
      dt_expiracao date   , 
      ativo char  (1)   NOT NULL    DEFAULT 'T', 
      mes_registro text   , 
      ano_registro text   , 
      mes_ano_registro text   , 
 PRIMARY KEY (id),
FOREIGN KEY(categoria_id) REFERENCES categoria(id),
FOREIGN KEY(cidade_id) REFERENCES cidade(id)) ; 

 
 CREATE UNIQUE INDEX unique_idx_cidade_nome ON cidade(nome);
 