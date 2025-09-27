<?php

class RetiradaService
{
    public static function getDevolucoesDia()
    {
        $devolucoes = [];
        
        $items = ItemRetirada::where('dt_devolucao', '=', date('Y-m-d'))->load();
        
        if ($items)
        {
            foreach ($items as $item_retirada)
            {
                if (empty($devolucoes[$item_retirada->retirada->usuario_id]))
                {
                    $devolucoes[$item_retirada->retirada->usuario_id] = [];
                }
                
                $devolucoes[$item_retirada->retirada->usuario_id][$item_retirada->id] = "{$item_retirada->item->barcode} - {$item_retirada->item->livro->titulo}";
            }
            
        }
        
        return $devolucoes;
    }
    
    public static function getDevolucoesProximas()
    {
        $devolucoes = [];
        
        $items = ItemRetirada::where('dt_devolucao', 'IS', NULL)->where('(SELECT dt_vencimento FROM retirada WHERE id = retirada_id)', '=', date('Y-m-d', strtotime('+ 1 day')))->load();
        
        if ($items)
        {
            foreach ($items as $item_retirada)
            {
                if (empty($devolucoes[$item_retirada->retirada->usuario_id]))
                {
                    $devolucoes[$item_retirada->retirada->usuario_id] = [];
                }
                
                $devolucoes[$item_retirada->retirada->usuario_id][$item_retirada->id] = "{$item_retirada->item->barcode} - {$item_retirada->item->livro->titulo}";
            }
            
        }
        
        return $devolucoes;
    }
}
