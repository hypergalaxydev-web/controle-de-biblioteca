<?php

class CrontabService
{
    public static function confirmarDevolucoes()
    {
        try
        {
            TTransaction::open('biblioteca');
            
            $devolucoes = RetiradaService::getDevolucoesDia();
            
            $preferences = SystemPreference::getAllPreferences();

            if (empty($preferences['mail_from']) || empty($preferences['smtp_auth']) || empty($preferences['smtp_user']) || empty($preferences['smtp_pass']) || empty($preferences['smtp_port']) || empty($preferences['smtp_host']))
            {
                throw new Exception('configurações de e-mail não realizadas');
            }
            
            $template = Template::getTemplateConfirmacaoDevolucao();
            
            if ($devolucoes)
            {
                foreach ($devolucoes as $usuario_id => $livros_devolvidos)
                {
                    $usuario = Usuario::find($usuario_id);
                    
                    try
                    {
                        $livros = implode('<br/>', $livros_devolvidos);
                        
                        $data = date('d/m/Y');
                        
                        $assunto = str_replace('{$livros}', $livros, $template->assunto);
                        $assunto = str_replace('{$usuario_nome}', $usuario->nome, $assunto);
                        $assunto = str_replace('{$dt_devolucao}', $data, $assunto);
                        
                        $corpo = str_replace('{$livros}', $livros, $template->corpo);
                        $corpo = str_replace('{$usuario_nome}', $usuario->nome, $corpo);
                        $corpo = str_replace('{$dt_devolucao}', $data, $corpo);
                        
                        MailService::send($usuario->email, $assunto, $corpo, 'html');
                    }
                    catch(Exception $e)
                    {
                        echo $usuario->email . ': ';
                        echo $e->getMessage() . PHP_EOL;
                    }
                }
            }
            
            TTransaction::close();
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            echo $e->getMessage() . PHP_EOL;
        }
    }
    
    public static function avisarDevolucoesProximasDoVencimento()
    {
        try
        {
            TTransaction::open('biblioteca');
            
            $devolucoes = RetiradaService::getDevolucoesProximas();
            
            $preferences = SystemPreference::getAllPreferences();

            if (empty($preferences['mail_from']) || empty($preferences['smtp_auth']) || empty($preferences['smtp_user']) || empty($preferences['smtp_pass']) || empty($preferences['smtp_port']) || empty($preferences['smtp_host']))
            {
                throw new Exception('configurações de e-mail não realizadas');
            }
            
            $template = Template::getTemplatePrazoDevolucao();
            
            if ($devolucoes)
            {
                foreach ($devolucoes as $usuario_id => $livros_devolvidos)
                {
                    $usuario = Usuario::find($usuario_id);
                    
                    try
                    {
                        $livros = implode('<br/>', $livros_devolvidos);
                        $data = date('d/m/Y', strtotime("+1 day"));
                        
                        $assunto = str_replace('{$livros}', $livros, $template->assunto);
                        $assunto = str_replace('{$usuario_nome}', $usuario->nome, $assunto);
                        $assunto = str_replace('{$dt_devolucao}', $data, $assunto);
                        
                        $corpo = str_replace('{$livros}', $livros, $template->corpo);
                        $corpo = str_replace('{$usuario_nome}', $usuario->nome, $corpo);
                        $corpo = str_replace('{$dt_devolucao}', $data, $corpo);
                        
                        MailService::send($usuario->email, $assunto, $corpo, 'html');
                    }
                    catch(Exception $e)
                    {
                        echo $usuario->email . ': ';
                        echo $e->getMessage() . PHP_EOL;
                    }
                }
            }
            
            TTransaction::close();
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            echo $e->getMessage() . PHP_EOL;
        }
    }
    
}
