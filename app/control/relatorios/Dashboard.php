<?php

class Dashboard extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_Dashboard';

    /**
     * Table
     */
     private $lancamentos;

    /**
     * Indicadores
     */
    private $retiradasHj;
    private $devolucoesHj;
    private $devolucoesPrevistas;

    /**
     * Bars
     */
    private $chartRetiradasMes;
    private $chartNovosUsuarioMes;

    /**
     * Lines
     */
     private $chartNovosUsuarioDia;
     private $chartRetiradasDia;

     /**
      * Pie
      */
     private $chartLivroPorColecao;
     private $chartLivroPorStatus;

     private $meses = ['01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr', '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago', '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'];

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
        $this->form->setFormTitle("DashboardGerencial");


        $mes = new TCombo('mes');
        $ano = new TEntry('ano');
        $button_filtrar = new TButton('button_filtrar');


        $mes->addItems(["01"=>"Janeiro","02"=>"Fevereiro","03"=>"Março","04"=>"Abril","05"=>"Maio","06"=>"Junho","07"=>"Julho","08"=>"Agosto","09"=>"Setembro","10"=>"Outubro","11"=>"Novembro","12"=>"Dezembro"]);
        $mes->enableSearch();
        $ano->setMask('9999');
        $button_filtrar->setAction(new TAction(['Dashboard', 'onShow']), "Filtrar");
        $button_filtrar->addStyleClass('btn-default');
        $button_filtrar->setImage('fas:search #000000');
        $mes->setSize('100%');
        $ano->setSize('100%');

        $mes->setValue($param['mes']??null);
        $ano->setValue($param['ano']??null);


        $row1 = $this->form->addFields([new TLabel("Mês:", null, '14px', null, '100%'),$mes],[new TLabel("Ano:", null, '14px', null),$ano],[new TLabel(" ", null, '14px', null, '100%'),$button_filtrar]);
        $row1->layout = [' col-sm-3',' col-sm-3','col-sm-6'];

        $this->retiradasHj = new THtmlRenderer('app/resources/info-box.html');
        $this->devolucoesHj = new THtmlRenderer('app/resources/info-box.html');
        $this->devolucoesPrevistas = new THtmlRenderer('app/resources/info-box.html');

        $this->lancamentos = new BootstrapDatagridWrapper(new TDataGrid);

        $this->chartRetiradasMes = new THtmlRenderer('app/resources/google_column_chart.html');
        $this->chartNovosUsuarioMes = new THtmlRenderer('app/resources/google_column_chart.html');

        $this->chartNovosUsuarioDia = new THtmlRenderer('app/resources/google_line_chart.html');
        $this->chartRetiradasDia = new THtmlRenderer('app/resources/google_line_chart.html');

        $this->chartLivroPorColecao = new THtmlRenderer('app/resources/google_pie_chart.html');
        $this->chartLivroPorStatus = new THtmlRenderer('app/resources/google_pie_chart.html');

        $row = $this->form->addFields([$this->lancamentos]);
        $row->layout = [' col-sm-12'];

        $row = $this->form->addFields([$this->retiradasHj], [$this->devolucoesHj], [$this->devolucoesPrevistas]);
        $row->layout = [' col-sm-4',' col-sm-4','col-sm-4'];

        $row = $this->form->addFields([$this->chartLivroPorStatus], [$this->chartLivroPorColecao]);
        $row->layout = ['col-sm-6', 'col-sm-6'];

        $row = $this->form->addFields([$this->chartNovosUsuarioDia], [$this->chartNovosUsuarioMes]);
        $row->layout = ['col-sm-6', 'col-sm-6'];

        $row = $this->form->addFields([$this->chartRetiradasDia], [$this->chartRetiradasMes]);
        $row->layout = ['col-sm-6', 'col-sm-6'];

        // create the form actions

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            // $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public function onShow($param = null)
    {               

        try
        {
            TTransaction::open('biblioteca');

            $retiradasHj = ItemRetirada::where('(SELECT dt_emprestimo FROM retirada WHERE id = retirada_id)', '=', date('Y-m-d'))->count();
            $devolucoesHj = ItemRetirada::where('dt_devolucao', '=', date('Y-m-d'))->count();
            $devolucoesPrevistas = ItemRetirada::where('dt_devolucao', 'IS', NULL)->where('(SELECT dt_vencimento FROM retirada WHERE id = retirada_id)', '=', date('Y-m-d'))->count();

            $this->retiradasHj->enableSection('main', ['title' => 'Retiradas hoje', 'icon' => 'calendar-check', 'background' => 'green', 'value' => $retiradasHj]);
            $this->devolucoesHj->enableSection('main', ['title' => 'Devoluções hoje', 'icon' => 'calendar-check', 'background' => 'aqua', 'value' => $devolucoesHj]);
            $this->devolucoesPrevistas->enableSection('main', ['title' => 'Devoluções previstas para hoje', 'icon' => 'calendar-check', 'background' => 'amber', 'value' => $devolucoesPrevistas]);

            $livros = new TRepository('Item');
            $livros->groupBy("(SELECT descricao FROM estado_item WHERE estado_id = estado_item.id)");
            $livros = $livros->countBy('id', 'qtd');

            if ($livros)
            {
                $data = [];
                $data[] = [ 'Estado', 'Qtde' ];

                foreach($livros as $livro)
                {
                    $livro->descricao = $livro->descricao ?? $livro->{"(SELECT descricao FROM estado_item WHERE estado_id = estado_item.id)"};
                    $data[] = [$livro->descricao, (float) $livro->qtd];
                }

                $this->chartLivroPorStatus->enableSection('main', [
                    'data'   => json_encode($data),
                    'width'  => '100%',
                    'height'  => '300px',
                    'title'  => 'Livros por estado',
                    'ytitle' => 'Estado', 
                    'xtitle' => 'Qtde',
                    'uniqid' => uniqid()
                ]);
            }

            $livros = new TRepository('Item');
            $livros->groupBy("(SELECT colecao.descricao FROM livro, colecao WHERE livro.id = livro_id AND colecao_id = colecao.id)");
            $livros = $livros->countBy('id', 'qtd');

            if ($livros)
            {
                $data = [];
                $data[] = [ 'Colção', 'Qtde' ];

                foreach($livros as $livro)
                {
                    $livro->descricao = $livro->descricao ?? $livro->{"(SELECT colecao.descricao FROM livro, colecao WHERE livro.id = livro_id AND colecao_id = colecao.id)"};
                    $data[] = [$livro->descricao, (float) $livro->qtd];
                }

                $this->chartLivroPorColecao->enableSection('main', [
                    'data' => json_encode($data),
                    'width'  => '100%',
                    'height'  => '300px',
                    'title'  => 'Livros por coleção',
                    'ytitle' => 'Coleção', 
                    'xtitle' => 'Qtde',
                    'uniqid' => uniqid()
                ]);
            }

            $lancamentos = Item::where('estado_id', '=', EstadoItem::PRE_LANCAMENTO)->load();

            if ($lancamentos)
            {
                $this->lancamentos->addColumn(new TDataGridColumn('titulo', "Próximos lançamentos", 'left'));
                $this->lancamentos->style = 'width: 100%';
                $this->lancamentos->setHeight(250);
                $this->lancamentos->createModel();

                foreach ($lancamentos as $item)
                {
                    $this->lancamentos->addItem((object) ['titulo' => $item->livro->titulo]);
                }
            }

            $criteria = new TCriteria;

            if (! empty($param['mes']))
            {
                $criteria->add(new TFilter("(SELECT mes_emprestimo FROM retirada WHERE retirada.id = retirada_id)", "=", $param['mes']));
            }

            if (! empty($param['ano']))
            {
                $criteria->add(new TFilter("(SELECT ano_emprestimo FROM retirada WHERE retirada.id = retirada_id)", "=", $param['ano']));
            }

            $retirada = new TRepository('ItemRetirada');
            $retirada->setCriteria($criteria);
            $retirada->groupBy("(SELECT ano_mes_emprestimo FROM retirada WHERE retirada.id = retirada_id)");
            $retiradasmes = $retirada->countBy('id', 'retiradas');

            if ($retiradasmes)
            {
                $data = [];
                $data[] = [ 'Mês', 'Retiradas' ];

                foreach($retiradasmes as $retirada)
                {
                    $retirada->ano_mes_emprestimo = $retirada->ano_mes_emprestimo ?? $retirada->{"(SELECT ano_mes_emprestimo FROM retirada WHERE retirada.id = retirada_id)"};
                    $data[] = [$this->meses[substr($retirada->ano_mes_emprestimo, 4, 2)] . '/' . substr($retirada->ano_mes_emprestimo, 2, 2), (float) $retirada->retiradas];
                }

                $this->chartRetiradasMes->enableSection('main', [
                    'data' => json_encode($data),
                    'width' => '100%',
                    'height' => '350px',
                    'title' => 'Retirada por mês',
                    'ytitle' => 'Retiradas',
                    'xtitle' => 'Mês',
                    'uniqid' => uniqid()
                ]);
            }

            $retirada = new TRepository('ItemRetirada');
            $retirada->setCriteria($criteria);
            $retirada->groupBy("(SELECT dt_emprestimo FROM retirada WHERE retirada.id = retirada_id)");
            $retiradasdia = $retirada->countBy('id', 'retiradas');

            if ($retiradasdia)
            {
                $data = [];
                $data[] = [ 'Data', 'Retiradas' ];

                foreach($retiradasdia as $retirada)
                {
                    $retirada->dt_emprestimo = $retirada->dt_emprestimo ?? $retirada->{"(SELECT dt_emprestimo FROM retirada WHERE retirada.id = retirada_id)"};
                    $data[] = [TDate::date2br($retirada->dt_emprestimo), (float) $retirada->retiradas];
                }

                $this->chartRetiradasDia->enableSection('main', [
                    'data' => json_encode($data),
                    'width' => '100%',
                    'height' => '350px',
                    'title' => 'Retirada por dia',
                    'ytitle' => 'Retiradas',
                    'xtitle' => 'Data',
                    'uniqid' => uniqid()
                ]);
            }

            $criteria = new TCriteria;

            if (! empty($param['mes']))
            {
                $criteria->add(new TFilter("mes_registro", "=", $param['mes']));
            }

            if (! empty($param['ano']))
            {
                $criteria->add(new TFilter("ano_registro", "=", $param['ano']));
            }

            $retirada = new TRepository('Usuario');
            $retirada->setCriteria($criteria);
            $retirada->groupBy("mes_ano_registro");
            $usuariomes = $retirada->countBy('id', 'qtde');

            if ($usuariomes)
            {
                $data = [];
                $data[] = [ 'Mês', 'Usuários' ];

                foreach($usuariomes as $usuario)
                {
                    $data[] = [$this->meses[substr($usuario->mes_ano_registro, 4, 2)] . '/' . substr($usuario->mes_ano_registro, 2, 2), (float) $usuario->qtde];
                }

                $this->chartNovosUsuarioMes->enableSection('main', [
                    'data' => json_encode($data),
                    'width' => '100%',
                    'height' => '350px',
                    'title' => 'Novos usuários por mês',
                    'ytitle' => 'Usuários',
                    'xtitle' => 'Mês',
                    'uniqid' => uniqid()
                ]);
            }

            $retirada = new TRepository('Usuario');
            $retirada->setCriteria($criteria);
            $retirada->groupBy("dt_registro");
            $usuariosdatas = $retirada->countBy('id', 'qtde');

            if ($usuariosdatas)
            {
                $data = [];
                $data[] = [ 'Data', 'Usuários' ];

                foreach($usuariosdatas as $usuario)
                {
                    $data[] = [TDate::date2br($usuario->dt_registro), (float) $usuario->qtde];
                }

                $this->chartNovosUsuarioDia->enableSection('main', [
                    'data' => json_encode($data),
                    'width' => '100%',
                    'height' => '350px',
                    'title' => 'Novos usuários por dia',
                    'ytitle' => 'Usuários',
                    'xtitle' => 'Data',
                    'uniqid' => uniqid()
                ]);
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

