CREATE TABLE assunto( 
      id number(10)   , 
      nome varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE autor( 
      id number(10)   , 
      nome varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE categoria( 
      id number(10)   , 
      descricao varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE cidade( 
      id number(10)   , 
      nome varchar  (100)    NOT NULL , 
      estado_id number(10)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE classificacao( 
      id number(10)   , 
      descricao varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE colecao( 
      id number(10)   , 
      descricao varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE editora( 
      id number(10)   , 
      nome varchar  (100)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado( 
      id number(10)    NOT NULL , 
      nome varchar  (100)    NOT NULL , 
      sigla char  (2)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE estado_item( 
      id number(10)   , 
      descricao varchar  (100)    NOT NULL , 
      etapa_cadastro char  (1)    DEFAULT 'F' , 
      ordem number(10)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE evento( 
      id number(10)    NOT NULL , 
      titulo varchar(3000)    NOT NULL , 
      conteudo varchar(3000)    NOT NULL , 
      inicio timestamp(0)    NOT NULL , 
      fim timestamp(0)    NOT NULL , 
      cor varchar(3000)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item( 
      id number(10)   , 
      livro_id number(10)    NOT NULL , 
      estado_id number(10)    NOT NULL , 
      barcode varchar  (100)    NOT NULL , 
      dt_aquisicao date    NOT NULL , 
      custo binary_double    DEFAULT 0  NOT NULL , 
      notas varchar  (100)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE item_retirada( 
      id number(10)    NOT NULL , 
      item_id number(10)    NOT NULL , 
      retirada_id number(10)    NOT NULL , 
      dt_devolucao date   , 
      ano_devolucao varchar(3000)   , 
      mes_devolucao varchar(3000)   , 
      ano_mes_devolucao varchar(3000)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro( 
      id number(10)   , 
      titulo varchar  (100)    NOT NULL , 
      isbn varchar  (100)    NOT NULL , 
      colecao_id number(10)    NOT NULL , 
      autor_id number(10)    NOT NULL , 
      numero_chamada varchar  (100)   , 
      edicao varchar  (100)    NOT NULL , 
      volume varchar  (100)   , 
      classificacao_id number(10)    NOT NULL , 
      editora_id number(10)    NOT NULL , 
      publicacao_local varchar  (100)   , 
      publicacao_data date    NOT NULL , 
      resumo varchar(3000)   , 
      notas varchar(3000)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_assunto( 
      id number(10)   , 
      livro_id number(10)    NOT NULL , 
      assunto_id number(10)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE livro_autor( 
      id number(10)   , 
      livro_id number(10)    NOT NULL , 
      autor_id number(10)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE retirada( 
      id number(10)   , 
      usuario_id number(10)    NOT NULL , 
      dt_emprestimo date    NOT NULL , 
      dt_vencimento date    NOT NULL , 
      ano_emprestimo varchar(3000)   , 
      mes_emprestimo varchar(3000)   , 
      ano_mes_emprestimo varchar(3000)   , 
      ano_vencimento varchar(3000)   , 
      mes_vencimento varchar(3000)   , 
      ano_mes_vencimento varchar(3000)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE template( 
      id number(10)    NOT NULL , 
      assunto varchar(3000)    NOT NULL , 
      corpo varchar(3000)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE usuario( 
      id number(10)   , 
      nome varchar  (100)    NOT NULL , 
      dt_nascimento date   , 
      endereco varchar  (100)    NOT NULL , 
      cidade_id number(10)   , 
      telefone varchar  (100)    NOT NULL , 
      email varchar  (100)    NOT NULL , 
      login varchar  (100)    NOT NULL , 
      password varchar  (100)   , 
      categoria_id number(10)    NOT NULL , 
      dt_registro date   , 
      dt_expiracao date   , 
      ativo char  (1)    DEFAULT 'T'  NOT NULL , 
      mes_registro varchar(3000)   , 
      ano_registro varchar(3000)   , 
      mes_ano_registro varchar(3000)   , 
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
 CREATE SEQUENCE assunto_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER assunto_id_seq_tr 

BEFORE INSERT ON assunto FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT assunto_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE autor_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER autor_id_seq_tr 

BEFORE INSERT ON autor FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT autor_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE categoria_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER categoria_id_seq_tr 

BEFORE INSERT ON categoria FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT categoria_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE cidade_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER cidade_id_seq_tr 

BEFORE INSERT ON cidade FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT cidade_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE classificacao_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER classificacao_id_seq_tr 

BEFORE INSERT ON classificacao FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT classificacao_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE colecao_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER colecao_id_seq_tr 

BEFORE INSERT ON colecao FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT colecao_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE editora_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER editora_id_seq_tr 

BEFORE INSERT ON editora FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT editora_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE estado_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER estado_id_seq_tr 

BEFORE INSERT ON estado FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT estado_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE estado_item_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER estado_item_id_seq_tr 

BEFORE INSERT ON estado_item FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT estado_item_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE evento_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER evento_id_seq_tr 

BEFORE INSERT ON evento FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT evento_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE item_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER item_id_seq_tr 

BEFORE INSERT ON item FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT item_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE item_retirada_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER item_retirada_id_seq_tr 

BEFORE INSERT ON item_retirada FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT item_retirada_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE livro_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER livro_id_seq_tr 

BEFORE INSERT ON livro FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT livro_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE livro_assunto_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER livro_assunto_id_seq_tr 

BEFORE INSERT ON livro_assunto FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT livro_assunto_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE livro_autor_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER livro_autor_id_seq_tr 

BEFORE INSERT ON livro_autor FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT livro_autor_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE retirada_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER retirada_id_seq_tr 

BEFORE INSERT ON retirada FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT retirada_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE template_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER template_id_seq_tr 

BEFORE INSERT ON template FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT template_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE usuario_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER usuario_id_seq_tr 

BEFORE INSERT ON usuario FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT usuario_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
 