SET IDENTITY_INSERT template ON; 

INSERT INTO template (id,assunto,corpo) VALUES (1,'Aviso de vencimento próximo','Olá <b>{$usuario_nome}</b><br/>Os livros abaixo estão com o vencimento para {$dt_devolucao}:<br/><br/>{$livros}<br/><br/>Att.'); 

INSERT INTO template (id,assunto,corpo) VALUES (2,'Confirmação de devolução','Olá <b>{$usuario_nome}</b><br/>Confirmamos o recebimento dos livros:<br/><br/>{$livros}<br/><br/>Att.'); 

SET IDENTITY_INSERT template OFF; 
