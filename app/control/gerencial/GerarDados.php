<?php

class GerarDados extends TPage
{
    public function __construct($param)
    {
        parent::__construct();
    }
    
    // função executa ao clicar no item de menu
    public function onShow($param = null)
    {
        TTransaction::open('permission');
        if (! SystemUsers::find(3))
        {
            $con = TTransaction::get();
            $con->query("INSERT INTO system_users (id, name, login, password) VALUES (3,'Usuário', 'usuario', 'usuario')");
            $con->query("INSERT INTO system_user_group (id, system_user_id, system_group_id) VALUES ((SELECT max(id) + 1 FROM system_user_group), 3, (SELECT id FROM system_group WHERE name = 'Retiradas'));");
        }
        TTransaction::close();
        TTransaction::open('biblioteca');
        if (! Livro::find(1))
        {
            $con = TTransaction::get();
            $con->query("INSERT INTO autor VALUES(1,'Rohmer, Sax')");
            $con->query("INSERT INTO autor VALUES(2,'Whitman, Walt')");
            $con->query("INSERT INTO autor VALUES(3,'Austen, Jane')");
            $con->query("INSERT INTO autor VALUES(4,'Joyce, James')");
            $con->query("INSERT INTO autor VALUES(5,'Doyle, Arthur Conan')");
            $con->query("INSERT INTO autor VALUES(6,'Ambler, Scott')");
            $con->query("INSERT INTO autor VALUES(7,'Sadalage, Pramodkumar')");
            $con->query("INSERT INTO autor VALUES(8,'Hunt, Andrew')");
            $con->query("INSERT INTO autor VALUES(9,'Thomas, David')");
            $con->query("INSERT INTO autor VALUES(10,'Fowler, Martin')");
            $con->query("INSERT INTO autor VALUES(11,'Leffingwell, Dean')");
            $con->query("INSERT INTO autor VALUES(12,'Widrig, Don')");
            $con->query("INSERT INTO autor VALUES(13,'Cockburn, Alistair')");
            $con->query("INSERT INTO autor VALUES(14,'Kotler, Philip')");
            $con->query("INSERT INTO autor VALUES(15,'Clarke')");
            $con->query("INSERT INTO autor VALUES(16,'Fox, Karen')");
            $con->query("INSERT INTO assunto VALUES(1,'Educação')");
            $con->query("INSERT INTO assunto VALUES(2,'Computação')");
            $con->query("INSERT INTO assunto VALUES(3,'Biologia')");
            $con->query("INSERT INTO assunto VALUES(4,'Psicologia')");
            $con->query("INSERT INTO assunto VALUES(5,'Física')");
            $con->query("INSERT INTO assunto VALUES(6,'História')");
            $con->query("INSERT INTO assunto VALUES(7,'Romance')");
            $con->query("INSERT INTO assunto VALUES(8,'Contos')");
            $con->query("INSERT INTO assunto VALUES(9,'Polícia')");
            $con->query("INSERT INTO assunto VALUES(10,'Programação')");
            $con->query("INSERT INTO assunto VALUES(11,'Databases')");
            $con->query("INSERT INTO assunto VALUES(12,'Modelagem')");
            $con->query("INSERT INTO assunto VALUES(13,'Requisitos de software')");
            $con->query("INSERT INTO assunto VALUES(14,'Saúde')");
            $con->query("INSERT INTO assunto VALUES(15,'Marketing')");
            $con->query("INSERT INTO assunto VALUES(16,'Administração')");
            $con->query("INSERT INTO editora VALUES(1,'Gutemberg project')");
            $con->query("INSERT INTO editora VALUES(2,'Addison-Wesley')");
            $con->query("INSERT INTO editora VALUES(3,'Prentice Hall')");
            $con->query("INSERT INTO colecao VALUES(1,'Livro')");
            $con->query("INSERT INTO colecao VALUES(2,'Periódico')");
            $con->query("INSERT INTO colecao VALUES(3,'DVD')");
            $con->query("INSERT INTO colecao VALUES(4,'CD')");
            $con->query("INSERT INTO classificacao VALUES(1,'Música')");
            $con->query("INSERT INTO classificacao VALUES(2,'Medicina')");
            $con->query("INSERT INTO classificacao VALUES(3,'Ciência')");
            $con->query("INSERT INTO classificacao VALUES(4,'História')");
            $con->query("INSERT INTO classificacao VALUES(5,'Administração')");
            $con->query("INSERT INTO classificacao VALUES(6,'Lei')");
            $con->query("INSERT INTO classificacao VALUES(7,'Saúde')");
            $con->query("INSERT INTO classificacao VALUES(8,'Literatura')");
            $con->query("INSERT INTO estado VALUES(1,'São Paulo', 'SP')");
            $con->query("INSERT INTO estado VALUES(2,'Rio de Janeiro', 'RJ')");
            $con->query("INSERT INTO estado VALUES(3,'Rio Grande do Sul', 'RS')");
            $con->query("INSERT INTO estado VALUES(4,'Belo Horizonte', 'BH')");
            $con->query("INSERT INTO cidade VALUES(1,'São Paulo', 1)");
            $con->query("INSERT INTO cidade VALUES(2,'Rio de Janeiro', 2)");
            $con->query("INSERT INTO cidade VALUES(3,'Porto Alegre', 3)");
            $con->query("INSERT INTO cidade VALUES(4,'Belo Horizonte', 4)");
            $con->query("INSERT INTO estado_item VALUES(1,'Disponível', 'F', 4)");
            $con->query("INSERT INTO estado_item VALUES(2,'Retirado', 'F', 5)");
            $con->query("INSERT INTO estado_item VALUES(3,'Perdido', 'F', 6)");
            $con->query("INSERT INTO estado_item VALUES(4,'Descartado', 'F', 7)");
            $con->query("INSERT INTO estado_item VALUES(5,'Pré-cadastro', 'T', 1)");
            $con->query("INSERT INTO estado_item VALUES(6,'Em revisão', 'T', 2)");
            $con->query("INSERT INTO estado_item VALUES(7,'Pré-lançamento', 'T', 3)");
            $con->query("INSERT INTO categoria VALUES(1,'Estudante')");
            $con->query("INSERT INTO categoria VALUES(2,'Funcionário')");
            $con->query("INSERT INTO categoria VALUES(3,'Professor')");
            
            $con->query("INSERT INTO usuario VALUES(1,'Ayrton Senna','1970-03-21','Rua Bento Gonçalves, 123',1,'9393-7474','ayrton.senna@gmail.com','ayrton','senna',1,'2022-07-01','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(2,'Alain Prost','1955-02-24','Rua Avelino Tallini, 171',2,'9374-3739','alain.prost@gmail.com','alain','prost',2,'2022-07-02','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(3,'Gerhard Berger','1959-08-27','Rua Benjamin Constant, 123',3,'9384-4729','gerhard.berger@gmail.com','gerhard','berger',3,'2022-07-03','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(4,'Thierry Boutsen','1957-07-13','Rua Júlio de Castilhos, 848',4,'9383-4748','thierry.boutsen@gmail.com','thierry','boutsen',1,'2022-07-03','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(5,'Michele Alboreto','1956-12-23','Rua Alberto Torres, 123',1,'8404-2827','michele.alboreto@gmail.com','michele','alboreto',1,'2022-07-04','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(6,'Nelson Piquet','1952-08-17','Rua Bento Gonçalves, 837',1,'8364-3733','nelson.piquet@gmail.com','nelson','piquet',1,'2022-07-10','2023-07-10', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(7,'Ivan Capelli','1963-05-24','Rua Alberto Pasqualini, 939',2,'9473-0273','ivan.capelli@gmail.com','ivan','capelli',1,'2022-07-10','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(8,'Derek Warwick','1954-08-27','Rua Júlio de Castilhos, 837',3,'7492-8302','derek.warwick@gmail.com','derek','warwick',1,'2022-07-10','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(9,'Nigel Mansell','1953-08-08','Rua Benjamin Constant, 938',3,'7492-8278','nigel.mansell@gmail.com','nigel','mansell',1,'2022-07-11','2023-07-30', 'T', '07', '2022', '202207')");
            $con->query("INSERT INTO usuario VALUES(10,'Alessandro Nannini','1959-07-07','Rua Alberto Pasqualini, 837',3,'7492-4729','alessandro.nannini@gmail.com','alessandro','nannini',3,'2022-07-11','2023-07-30', 'T', '07', '2022', '202207')");
            
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(1,'Tales of Secret Egypt ','849228485048','T833 R345',1,'1','1',1,8,1,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(2,'Leaves of Grass','23424635645','L234 W724',2,'1','1',1,8,1,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(3,'Pride and Prejudice','29293038483','P937 A942',3,'1','1',1,8,1,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(4,'Ulysses','029298389395654','U938 J935',4,'1','1',1,8,1,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(5,'The Adventures of Sherlock Holmes','0289302949423','T938 D729',5,'1','1',1,8,1,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(6,'Refactoring Databases: Evolutionary Database Design','978-0321293534','R938 A838',6,'1','1',1,3,2,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(7,'The Pragmatic Programmer: From Journeyman to Master','978-0201616224','P938 ',8,'1','1',1,3,2,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(8,'UML Distilled: A Brief Guide to the Standard Object Modeling Language','978-0321193681','U938 F947',10,'1','1',1,3,2,NULL,'2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(9,'Managing Software Requirements: A Use Case Approach','978-0321122476','M873 L738',11,'1','1',1,3,2,NULL,'2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(10,'Writing Effective Use Cases','978-0201702255','W837 C836',13,'1','1',1,3,2,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(11,'Marketing for Health Care Organizations','978-0135575628','M838 K893',14,'1','1',1,5,3,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro (id, titulo, isbn, numero_chamada, autor_id, edicao, volume, colecao_id, classificacao_id, editora_id, publicacao_local, publicacao_data, resumo, notas) VALUES(12,'Strategic Marketing for Educational Institutions','978-0136689898','S938 K938',14,'1','1',1,5,3,'New York','2012-07-02',NULL,NULL)");
            $con->query("INSERT INTO livro_autor VALUES(3,4,4)");
            $con->query("INSERT INTO livro_autor VALUES(4,5,5)");
            $con->query("INSERT INTO livro_autor VALUES(6,6,6)");
            $con->query("INSERT INTO livro_autor VALUES(7,6,7)");
            $con->query("INSERT INTO livro_autor VALUES(8,7,8)");
            $con->query("INSERT INTO livro_autor VALUES(9,7,9)");
            $con->query("INSERT INTO livro_autor VALUES(10,8,10)");
            $con->query("INSERT INTO livro_autor VALUES(11,8,NULL)");
            $con->query("INSERT INTO livro_autor VALUES(12,9,11)");
            $con->query("INSERT INTO livro_autor VALUES(13,9,12)");
            $con->query("INSERT INTO livro_autor VALUES(14,10,13)");
            $con->query("INSERT INTO livro_autor VALUES(15,11,14)");
            $con->query("INSERT INTO livro_autor VALUES(16,11,15)");
            $con->query("INSERT INTO livro_autor VALUES(17,12,14)");
            $con->query("INSERT INTO livro_autor VALUES(18,12,16)");
            $con->query("INSERT INTO livro_autor VALUES(20,2,2)");
            $con->query("INSERT INTO livro_autor VALUES(21,3,3)");
            $con->query("INSERT INTO livro_autor VALUES(22,1,1)");
            $con->query("INSERT INTO livro_assunto VALUES(6,4,4)");
            $con->query("INSERT INTO livro_assunto VALUES(7,4,7)");
            $con->query("INSERT INTO livro_assunto VALUES(8,5,6)");
            $con->query("INSERT INTO livro_assunto VALUES(9,5,7)");
            $con->query("INSERT INTO livro_assunto VALUES(11,6,2)");
            $con->query("INSERT INTO livro_assunto VALUES(12,6,10)");
            $con->query("INSERT INTO livro_assunto VALUES(13,7,2)");
            $con->query("INSERT INTO livro_assunto VALUES(14,7,11)");
            $con->query("INSERT INTO livro_assunto VALUES(15,8,2)");
            $con->query("INSERT INTO livro_assunto VALUES(16,8,12)");
            $con->query("INSERT INTO livro_assunto VALUES(17,9,2)");
            $con->query("INSERT INTO livro_assunto VALUES(18,9,13)");
            $con->query("INSERT INTO livro_assunto VALUES(19,10,2)");
            $con->query("INSERT INTO livro_assunto VALUES(20,10,13)");
            $con->query("INSERT INTO livro_assunto VALUES(21,11,15)");
            $con->query("INSERT INTO livro_assunto VALUES(22,11,14)");
            $con->query("INSERT INTO livro_assunto VALUES(23,11,16)");
            $con->query("INSERT INTO livro_assunto VALUES(24,12,16)");
            $con->query("INSERT INTO livro_assunto VALUES(25,12,15)");
            $con->query("INSERT INTO livro_assunto VALUES(26,12,1)");
            $con->query("INSERT INTO livro_assunto VALUES(30,2,7)");
            $con->query("INSERT INTO livro_assunto VALUES(31,3,7)");
            $con->query("INSERT INTO livro_assunto VALUES(32,1,6)");
            $con->query("INSERT INTO livro_assunto VALUES(33,1,7)");
            $con->query("INSERT INTO livro_assunto VALUES(34,1,8)");
            $con->query("INSERT INTO item VALUES(3,'0003',1,10.3,'2012-07-02',3,NULL)");
            $con->query("INSERT INTO item VALUES(4,'0004',1,10.4,'2012-07-02',4,NULL)");
            $con->query("INSERT INTO item VALUES(5,'0005',1,10.5,'2012-07-02',5,NULL)");
            $con->query("INSERT INTO item VALUES(2,'0002',1,10.2,'2012-07-02',2,NULL)");
            $con->query("INSERT INTO item VALUES(6,'0006',1,10.6,'2012-07-02',6,NULL)");
            $con->query("INSERT INTO item VALUES(7,'0007',1,10.7,'2012-07-02',7,NULL)");
            $con->query("INSERT INTO item VALUES(8,'0008',1,10.8,'2012-07-02',8,NULL)");
            $con->query("INSERT INTO item VALUES(9,'0009',1,10.9,'2012-07-02',9,NULL)");
            $con->query("INSERT INTO item VALUES(10,'0010',1,10.1,'2012-07-02',10,NULL)");
            $con->query("INSERT INTO item VALUES(11,'0011',1,10.11,'2012-07-02',11,NULL)");
            $con->query("INSERT INTO item VALUES(12,'0012',1,10.12,'2012-07-02',12,NULL)");
            $con->query("INSERT INTO item VALUES(1,'0001',1,10.10,'2012-07-02',1,NULL)");
        }
        
        $usuarios = Usuario::getObjects();
        $items = Item::getObjects();
        
        for ($i = 0; $i < 2000; $i++)
        {
            $retirada = new Retirada;
            $retirada->usuario_id = rand(1, count($usuarios));
            $retirada->dt_emprestimo = '2022-'. rand(1,12) . '-' . rand(1,28);
            $retirada->dt_vencimento = date('Y-m-d', strtotime($retirada->dt_emprestimo . ' + 7days'));
            $retirada->store();
            
            for ($j = 0; $j < rand(1, 4); $j++)
            {
                 $retirada_item = new ItemRetirada();
                 $retirada_item->item_id = rand(1, count($items));
                 
                 if (rand(1,4) == 2)
                 {
                    $retirada_item->dt_devolucao = date('Y-m-d', strtotime($retirada->dt_emprestimo . ' + 3days'));
                 }
                 
                 if (! $retirada_item->dt_devolucao && $retirada_item->item->estado_id != EstadoItem::DISPONIVEL)
                 {
                     continue;
                 }
                 
                 if (! $retirada_item->dt_devolucao)
                 {
                     $retirada_item->item->estado_id = EstadoItem::RETIRADO;
                     
                     $retirada_item->item->store();
                 }
                 
                 $retirada_item->retirada_id = $retirada->id;
                 $retirada_item->store();
            }     
        }
        
        TTransaction::close();
    }
}
