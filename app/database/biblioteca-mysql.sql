CREATE TABLE assunto( 
      `id`  INT  AUTO_INCREMENT    , 
      `nome` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE autor( 
      `id`  INT  AUTO_INCREMENT    , 
      `nome` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE categoria( 
      `id`  INT  AUTO_INCREMENT    , 
      `descricao` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE cidade( 
      `id`  INT  AUTO_INCREMENT    , 
      `nome` varchar  (100)   NOT NULL  , 
      `estado_id` int   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE classificacao( 
      `id`  INT  AUTO_INCREMENT    , 
      `descricao` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE colecao( 
      `id`  INT  AUTO_INCREMENT    , 
      `descricao` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE editora( 
      `id`  INT  AUTO_INCREMENT    , 
      `nome` varchar  (100)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE estado( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `nome` varchar  (100)   NOT NULL  , 
      `sigla` char  (2)   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE estado_item( 
      `id`  INT  AUTO_INCREMENT    , 
      `descricao` varchar  (100)   NOT NULL  , 
      `etapa_cadastro` char  (1)     DEFAULT 'F', 
      `ordem` int   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE evento( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `titulo` text   NOT NULL  , 
      `conteudo` text   NOT NULL  , 
      `inicio` datetime   NOT NULL  , 
      `fim` datetime   NOT NULL  , 
      `cor` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE item( 
      `id`  INT  AUTO_INCREMENT    , 
      `livro_id` int   NOT NULL  , 
      `estado_id` int   NOT NULL  , 
      `barcode` varchar  (100)   NOT NULL  , 
      `dt_aquisicao` date   NOT NULL  , 
      `custo` double   NOT NULL    DEFAULT 0, 
      `notas` varchar  (100)   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE item_retirada( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `item_id` int   NOT NULL  , 
      `retirada_id` int   NOT NULL  , 
      `dt_devolucao` date   , 
      `ano_devolucao` text   , 
      `mes_devolucao` text   , 
      `ano_mes_devolucao` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE livro( 
      `id`  INT  AUTO_INCREMENT    , 
      `titulo` varchar  (100)   NOT NULL  , 
      `isbn` varchar  (100)   NOT NULL  , 
      `colecao_id` int   NOT NULL  , 
      `autor_id` int   NOT NULL  , 
      `numero_chamada` varchar  (100)   , 
      `edicao` varchar  (100)   NOT NULL  , 
      `volume` varchar  (100)   , 
      `classificacao_id` int   NOT NULL  , 
      `editora_id` int   NOT NULL  , 
      `publicacao_local` varchar  (100)   , 
      `publicacao_data` date   NOT NULL  , 
      `resumo` text   , 
      `notas` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE livro_assunto( 
      `id`  INT  AUTO_INCREMENT    , 
      `livro_id` int   NOT NULL  , 
      `assunto_id` int   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE livro_autor( 
      `id`  INT  AUTO_INCREMENT    , 
      `livro_id` int   NOT NULL  , 
      `autor_id` int   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE retirada( 
      `id`  INT  AUTO_INCREMENT    , 
      `usuario_id` int   NOT NULL  , 
      `dt_emprestimo` date   NOT NULL  , 
      `dt_vencimento` date   NOT NULL  , 
      `ano_emprestimo` text   , 
      `mes_emprestimo` text   , 
      `ano_mes_emprestimo` text   , 
      `ano_vencimento` text   , 
      `mes_vencimento` text   , 
      `ano_mes_vencimento` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE template( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `assunto` text   NOT NULL  , 
      `corpo` text   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE usuario( 
      `id`  INT  AUTO_INCREMENT    , 
      `nome` varchar  (100)   NOT NULL  , 
      `dt_nascimento` date   , 
      `endereco` varchar  (100)   NOT NULL  , 
      `cidade_id` int   , 
      `telefone` varchar  (100)   NOT NULL  , 
      `email` varchar  (100)   NOT NULL  , 
      `login` varchar  (100)   NOT NULL  , 
      `password` varchar  (100)   , 
      `categoria_id` int   NOT NULL  , 
      `dt_registro` date   , 
      `dt_expiracao` date   , 
      `ativo` char  (1)   NOT NULL    DEFAULT 'T', 
      `mes_registro` text   , 
      `ano_registro` text   , 
      `mes_ano_registro` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

 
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
