CREATE TABLE assunto( 
      id  SERIAL    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE autor( 
      id  SERIAL    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE categoria( 
      id  SERIAL    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE cidade( 
      id  SERIAL    , 
      nome varchar  (100)   NOT NULL  , 
      estado_id integer   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE classificacao( 
      id  SERIAL    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE colecao( 
      id  SERIAL    , 
      descricao varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE editora( 
      id  SERIAL    , 
      nome varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado( 
      id  SERIAL    NOT NULL  , 
      nome varchar  (100)   NOT NULL  , 
      sigla char  (2)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado_item( 
      id  SERIAL    , 
      descricao varchar  (100)   NOT NULL  , 
      etapa_cadastro char  (1)     DEFAULT 'F', 
      ordem integer   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE evento( 
      id  SERIAL    NOT NULL  , 
      titulo text   NOT NULL  , 
      conteudo text   NOT NULL  , 
      inicio timestamp   NOT NULL  , 
      fim timestamp   NOT NULL  , 
      cor text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item( 
      id  SERIAL    , 
      livro_id integer   NOT NULL  , 
      estado_id integer   NOT NULL  , 
      barcode varchar  (100)   NOT NULL  , 
      dt_aquisicao date   NOT NULL  , 
      custo float   NOT NULL    DEFAULT 0, 
      notas varchar  (100)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item_retirada( 
      id  SERIAL    NOT NULL  , 
      item_id integer   NOT NULL  , 
      retirada_id integer   NOT NULL  , 
      dt_devolucao date   , 
      ano_devolucao text   , 
      mes_devolucao text   , 
      ano_mes_devolucao text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro( 
      id  SERIAL    , 
      titulo varchar  (100)   NOT NULL  , 
      isbn varchar  (100)   NOT NULL  , 
      colecao_id integer   NOT NULL  , 
      autor_id integer   NOT NULL  , 
      numero_chamada varchar  (100)   , 
      edicao varchar  (100)   NOT NULL  , 
      volume varchar  (100)   , 
      classificacao_id integer   NOT NULL  , 
      editora_id integer   NOT NULL  , 
      publicacao_local varchar  (100)   , 
      publicacao_data date   NOT NULL  , 
      resumo text   , 
      notas text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_assunto( 
      id  SERIAL    , 
      livro_id integer   NOT NULL  , 
      assunto_id integer   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_autor( 
      id  SERIAL    , 
      livro_id integer   NOT NULL  , 
      autor_id integer   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE retirada( 
      id  SERIAL    , 
      usuario_id integer   NOT NULL  , 
      dt_emprestimo date   NOT NULL  , 
      dt_vencimento date   NOT NULL  , 
      ano_emprestimo text   , 
      mes_emprestimo text   , 
      ano_mes_emprestimo text   , 
      ano_vencimento text   , 
      mes_vencimento text   , 
      ano_mes_vencimento text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE template( 
      id  SERIAL    NOT NULL  , 
      assunto text   NOT NULL  , 
      corpo text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE usuario( 
      id  SERIAL    , 
      nome varchar  (100)   NOT NULL  , 
      dt_nascimento date   , 
      endereco varchar  (100)   NOT NULL  , 
      cidade_id integer   , 
      telefone varchar  (100)   NOT NULL  , 
      email varchar  (100)   NOT NULL  , 
      login varchar  (100)   NOT NULL  , 
      password varchar  (100)   , 
      categoria_id integer   NOT NULL  , 
      dt_registro date   , 
      dt_expiracao date   , 
      ativo char  (1)   NOT NULL    DEFAULT 'T', 
      mes_registro text   , 
      ano_registro text   , 
      mes_ano_registro text   , 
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
 
 CREATE index idx_cidade_estado_id on cidade(estado_id); 
CREATE index idx_item_livro_id on item(livro_id); 
CREATE index idx_item_estado_id on item(estado_id); 
CREATE index idx_item_retirada_item_id on item_retirada(item_id); 
CREATE index idx_item_retirada_retirada_id on item_retirada(retirada_id); 
CREATE index idx_livro_colecao_id on livro(colecao_id); 
CREATE index idx_livro_autor_id on livro(autor_id); 
CREATE index idx_livro_classificacao_id on livro(classificacao_id); 
CREATE index idx_livro_editora_id on livro(editora_id); 
CREATE index idx_livro_assunto_livro_id on livro_assunto(livro_id); 
CREATE index idx_livro_assunto_assunto_id on livro_assunto(assunto_id); 
CREATE index idx_livro_autor_livro_id on livro_autor(livro_id); 
CREATE index idx_livro_autor_autor_id on livro_autor(autor_id); 
CREATE index idx_retirada_usuario_id on retirada(usuario_id); 
CREATE index idx_usuario_categoria_id on usuario(categoria_id); 
CREATE index idx_usuario_cidade_id on usuario(cidade_id); 
