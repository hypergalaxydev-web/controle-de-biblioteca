<?php

class DetalheItemView extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_DetalheItemView';

    private $timeline;
    private $datagrid;

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct( $param = null)
    {
        parent::__construct();

        if(!empty($param['target_container']))
        {
            $this->adianti_target_container = $param['target_container'];
        }

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);
        // define the form title
        $this->form->setFormTitle("Detalhe do item");

        $this->timeline = new TTimeline();
        $this->timeline->setUseBothSides();
        $this->timeline->setTimeDisplayMask('dd/mm/yyyy');
        $this->timeline->setFinalIcon( 'fa:flag-checkered bg-red' );

        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->style = 'width: 100%;';
        $this->datagrid->setHeight(250);
        $this->datagrid->addColumn(new TDataGridColumn('nome', 'Nome', 'left'));
        $this->datagrid->addColumn(new TDataGridColumn('dt_retirada', 'Data retirada', 'left'));
        $this->datagrid->addColumn(new TDataGridColumn('dt_devolucao', 'Data devolução', 'left'));
        $this->datagrid->createModel();


        $this->form->appendPage('Histórico');
        $row = $this->form->addFields([$this->timeline]);
        $row->layout = ['col-sm-12'];

        $this->form->appendPage('Usuários');
        $row = $this->form->addFields([$this->datagrid]);
        $row->layout = ['col-sm-12'];
        $row->style = 'height: 750px; overflow: auto;';

        // create the form actions

        parent::setTargetContainer('adianti_right_panel');

        $btnClose = new TButton('closeCurtain');
        $btnClose->class = 'btn btn-sm btn-default';
        $btnClose->style = 'margin-right:10px;';
        $btnClose->onClick = "Template.closeRightPanel();";
        $btnClose->setLabel("Fechar");
        $btnClose->setImage('fas:times');

        $this->form->addHeaderWidget($btnClose);

        parent::add($this->form);

    }

    public function onShow($param = null)
    {               

        try
        {
            TTransaction::open('biblioteca');

            $retiradas = ItemRetirada::where('item_id', '=', $param['item_id'])->orderBy('(SELECT dt_emprestimo FROM retirada WHERE retirada.id = retirada_id)', 'desc')->load();

            if ($retiradas)
            {
                foreach ($retiradas as $key => $item_retirada)
                {
                    $side = $key % 2 == 0 ? 'left' : 'right';

                    $devolucao = ($item_retirada->dt_devolucao ? date('d/m/Y', strtotime($item_retirada->dt_devolucao)) : '');
                    $vencimento = date('d/m/Y', strtotime($item_retirada->retirada->dt_vencimento));
                    $emprestimo = date('d/m/Y', strtotime($item_retirada->retirada->dt_emprestimo));

                    $this->datagrid->addItem((object) [
                        'nome' => $item_retirada->retirada->usuario->nome,
                        'dt_retirada' => $emprestimo,
                        'dt_devolucao' => $devolucao,
                    ]);

                    $title = $item_retirada->retirada->usuario->nome;
                    $content = "Empréstimo: <b>" . $emprestimo . '</b><br/>';
                    $content .= "Vencimento: <b>" . $vencimento . '</b><br/>';
                    $content .= "Devolução: <b>" . $devolucao . '</b><br/>';

                    $this->timeline->addItem($item_retirada->id, $title, $content, $item_retirada->retirada->dt_emprestimo,  "fa:arrow-{$side} bg-green",  $side,  null );
                }
            }

            TTransaction::close();
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    } 

}

