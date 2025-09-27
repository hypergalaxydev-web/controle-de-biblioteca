<?php

class ItemKanbanView extends TPage
{
    private static $database = 'biblioteca';
    private static $activeRecord = 'Item';
    private static $primaryKey = 'id';

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct( $param )
    {
        try
        {
            parent::__construct();

            $kanban = new TKanban;
            $kanban->setItemDatabase(self::$database);

            $limit = 20;
            $kanban->setLoadMoreAction(new TAction([$this, 'onLoadMore'], $param), $limit);

            $criteriaStage = new TCriteria();
            $criteriaItem = new TCriteria();

            $criteriaStage->setProperty('order', 'ordem asc');
            $criteriaItem->setProperty('order', 'barcode asc');

            $filterVar = 'T';
            $criteriaStage->add(new TFilter('etapa_cadastro', '=', $filterVar)); 

            TTransaction::open(self::$database);
            $stages = EstadoItem::getObjects($criteriaStage);

            if($stages)
            {
                foreach ($stages as $key => $stage)
                {

                    $criteriaItemStage = clone $criteriaItem;
                    $criteriaItemStage->add(new TFilter('estado_id', '=', $stage->id));
                    $criteriaItemStage->setProperty('limit', $limit);

                    $kanban->addStage($stage->id, "{descricao}", $stage);

                    $items = Item::getObjects($criteriaItemStage);

                    if($items)
                    {
                        foreach ($items as $key => $item)
                        {

                            $kanban->addItem($item->id, $item->estado_id, "{livro->titulo}", "Editora: <b> {livro->editora->nome}  </b><br/>
Autor: <b> {livro->autor->nome}  </b><br/>
Volume: <b> {livro->volume}  </b><br/>
Edição: <b> {livro->edicao}  </b><br/>
Nº  chamada: <b> {livro->numero_chamada} </b> <br/> 
<br/> 
<b>{barcode}</b>", '', $item);

                        }    
                    }
                }    
            }

            $kanbanItemAction_LivroForm_onEdit = new TAction(['LivroForm', 'onEdit']);
            $kanbanItemAction_LivroForm_onEdit->setParameter("id", "{livro_id}");
            $kanbanItemAction_LivroForm_onEdit->setParameter("key", "{livro_id}");

            $kanban->addItemAction("Editar", $kanbanItemAction_LivroForm_onEdit, 'fas:edit #2196F3');
            $kanbanItemAction_ItemKanbanView_onDisponibilizar = new TAction(['ItemKanbanView', 'onDisponibilizar']);

            $kanban->addItemAction("Disponibilizar", $kanbanItemAction_ItemKanbanView_onDisponibilizar, 'fas:check #4CAF50');

            //$kanban->setTemplatePath('app/resources/card.html');

            $kanban->setItemDropAction(new TAction([__CLASS__, 'onUpdateItemDrop']));
            TTransaction::close();

            $container = new TVBox;

            $container->style = 'width: 100%';
            $container->class = 'form-container';
            if(empty($param['target_container']))
            {
                $container->add(TBreadCrumb::create(["Catálogo","Kanban"]));
            }
            $container->add($kanban);

            parent::add($container);
        }
        catch(Exception $e)
        {
            new TMessage('error', $e->getMessage());
        }
    }

    public function onDisponibilizar($param = null) 
    {
        try 
        {
            TTransaction::open(self::$database);
            $item = Item::find($param['id']);

            if ($item->estado_id != EstadoItem::PRE_LANCAMENTO)
            {
                throw new Exception("Para disponibilizar o livro precisa estar em pré-lançamento");
            }

            $item->estado_id = EstadoItem::DISPONIVEL;
            $item->store();
            TTransaction::close();

            TScript::create("$('[item_id={$item->id}]').remove();");

            new TMessage('info', 'Livro disponibilizado!');
            //</autoCode>
        }
        catch (Exception $e) 
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());    
        }
    }

    /**
     * Update item on drop
     */
    public static function onUpdateItemDrop($param)
    {
        try
        {
            TTransaction::open(self::$database);

            if (!empty($param['order']))
            {
                foreach ($param['order'] as $key => $id)
                {
                    $sequence = ++$key;

                    $item = new Item($id);
                    $item->barcode = $sequence;
                    $item->estado_id = $param['stage_id'];

                    $item->store();

                }

                TTransaction::close();
            }
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }

    public static function onLoadMore($param)
    {
        try
        {
            TTransaction::open(self::$database);
            $criteriaItem = new TCriteria;

            $criteriaItem->add(new TFilter('estado_id', '=', $param['key'])); 
            $criteriaItem->setProperty('offset', $param['offset']);
            $criteriaItem->setProperty('limit', $param['limit']);
            $criteriaItem->setProperty('order', 'barcode asc');

            $items = Item::getObjects($criteriaItem);

            if ($items)
            {
                $actions = [];
                $kanbanItemAction_LivroForm_onEdit = new TAction(['LivroForm', 'onEdit']);
                $kanbanItemAction_LivroForm_onEdit->setParameter("id", "{livro_id}");
            $kanbanItemAction_LivroForm_onEdit->setParameter("key", "{livro_id}");

                $actions[] = ["Editar", $kanbanItemAction_LivroForm_onEdit, 'fas:edit #2196F3'];
                $kanbanItemAction_ItemKanbanView_onDisponibilizar = new TAction(['ItemKanbanView', 'onDisponibilizar']);

                $actions[] = ["Disponibilizar", $kanbanItemAction_ItemKanbanView_onDisponibilizar, 'fas:check #4CAF50'];

                foreach($items as $item)
                {

                    TKanban::createItem($item->id, $item->estado_id, "{livro->titulo}", "Editora: <b> {livro->editora->nome}  </b><br/>
Autor: <b> {livro->autor->nome}  </b><br/>
Volume: <b> {livro->volume}  </b><br/>
Edição: <b> {livro->edicao}  </b><br/>
Nº  chamada: <b> {livro->numero_chamada} </b> <br/> 
<br/> 
<b>{barcode}</b>", '', $item, null, $actions);

                }
            }

            TTransaction::close();
        }
        catch(Exception $e)
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }

    public function onShow($param = null)
    {

    } 

}

