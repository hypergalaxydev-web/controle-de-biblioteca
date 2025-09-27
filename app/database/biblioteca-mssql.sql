CREATE TABLE assunto( 
      id  INT IDENTITY    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE autor( 
      id  INT IDENTITY    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE categoria( 
      id  INT IDENTITY    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE cidade( 
      id  INT IDENTITY    , 
      nome varchar  (100)   NOT NULL  , 
      estado_id int   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE classificacao( 
      id  INT IDENTITY    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE colecao( 
      id  INT IDENTITY    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE editora( 
      id  INT IDENTITY    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado( 
      id  INT IDENTITY    NOT NULL  , 
      nome varchar  (100)   NOT NULL  , 
      sigla char  (2)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado_item( 
      id  INT IDENTITY    , 
      descricao varchar  (100)   NOT NULL  , 
      etapa_cadastro char  (1)     DEFAULT 'F', 
      ordem int   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE evento( 
      id  INT IDENTITY    NOT NULL  , 
      titulo nvarchar(max)   NOT NULL  , 
      conteudo nvarchar(max)   NOT NULL  , 
      inicio datetime2   NOT NULL  , 
      fim datetime2   NOT NULL  , 
      cor nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item( 
      id  INT IDENTITY    , 
      livro_id int   NOT NULL  , 
      estado_id int   NOT NULL  , 
      barcode varchar  (100)   NOT NULL  , 
      dt_aquisicao date   NOT NULL  , 
      custo float   NOT NULL    DEFAULT 0, 
      notas varchar  (100)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item_retirada( 
      id  INT IDENTITY    NOT NULL  , 
      item_id int   NOT NULL  , 
      retirada_id int   NOT NULL  , 
      dt_devolucao date   , 
      ano_devolucao nvarchar(max)   , 
      mes_devolucao nvarchar(max)   , 
      ano_mes_devolucao nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro( 
      id  INT IDENTITY    , 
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
      resumo nvarchar(max)   , 
      notas nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_assunto( 
      id  INT IDENTITY    , 
      livro_id int   NOT NULL  , 
      assunto_id int   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_autor( 
      id  INT IDENTITY    , 
      livro_id int   NOT NULL  , 
      autor_id int   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE retirada( 
      id  INT IDENTITY    , 
      usuario_id int   NOT NULL  , 
      dt_emprestimo date   NOT NULL  , 
      dt_vencimento date   NOT NULL  , 
      ano_emprestimo nvarchar(max)   , 
      mes_emprestimo nvarchar(max)   , 
      ano_mes_emprestimo nvarchar(max)   , 
      ano_vencimento nvarchar(max)   , 
      mes_vencimento nvarchar(max)   , 
      ano_mes_vencimento nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE template( 
      id  INT IDENTITY    NOT NULL  , 
      assunto nvarchar(max)   NOT NULL  , 
      corpo nvarchar(max)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE usuario( 
      id  INT IDENTITY    , 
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
      mes_registro nvarchar(max)   , 
      ano_registro nvarchar(max)   , 
      mes_ano_registro nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

 
 ALTER TABLE cidade ADD UNIQUE (nome);
  
 ALTER TABLE cidade ADD CONSTRAINT fk_cidade_1 FOREIGN KEY (estado_id) references estado(id); 
ALTER TABLE item ADD CONSTRAINT fk_item_1 FOREIGN KEY (livro_id) references livro(id); 
ALTER TABLE item ADD CONSTRAINT fk_item_2 FOREIGN KEY (estado_id) references estado_item(id); 
ALTER TABLE item_retirada ADD CONSTRAINT fk_item_retirada_1 FOREIGN KEY (item_id) references item(id); 
ALTER TABLE item_retirada ADD CONSTRAINT fk_item_retirada_2 FOREIGN KEY (retirada_id) references retirada(id); 
ALTER TABLE livro ADD CONSTRAINT fk_livro_1 FOREIGN KEY (colecao_id) references colecao(id); 
ALTER TABLE livro ADD CONSTRAINT fk_livro_2 FOREIGN KEY (autor_id) references autor(id); 
ALTER TABLE livro ADD CONSTRAINT fk_livro_3 FOREIGN KEY (classificacao_id) references classificacao(id); 
ALTER TABLE livro ADD CONSTRAINT fk_livro_4 FOREIGN KEY (editora_id) references editora(id); 
ALTER TABLE livro_assunto ADD CONSTRAINT fk_livro_assunto_1 FOREIGN KEY (livro_id) references livro(id); 
ALTER TABLE livro_assunto ADD CONSTRAINT fk_livro_assunto_2 FOREIGN KEY (assunto_id) references assunto(id); 
ALTER TABLE livro_autor ADD CONSTRAINT fk_livro_autor_1 FOREIGN KEY (livro_id) references livro(id); 
ALTER TABLE livro_autor ADD CONSTRAINT fk_livro_autor_2 FOREIGN KEY (autor_id) references autor(id); 
ALTER TABLE retirada ADD CONSTRAINT fk_emprestimo_1 FOREIGN KEY (usuario_id) references usuario(id); 
ALTER TABLE usuario ADD CONSTRAINT fk_membro_1 FOREIGN KEY (categoria_id) references categoria(id); 
ALTER TABLE usuario ADD CONSTRAINT fk_membro_2 FOREIGN KEY (cidade_id) references cidade(id); 
