<?php

class RetiradaReport extends TPage
{
    private $form; // form
    private $loaded;
    private static $database = 'biblioteca';
    private static $activeRecord = 'ItemRetirada';
    private static $primaryKey = 'id';
    private static $formName = 'form_RetiradaReport';

    /**
     * Class constructor
     * Creates the page, the form and the listing
     */
    public function __construct()
    {
        parent::__construct();

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);

        // define the form title
        $this->form->setFormTitle("Retiradas");

        $criteria_item_id = new TCriteria();
        $criteria_retirada_usuario_id = new TCriteria();

        $item_id = new TDBCombo('item_id', 'biblioteca', 'Item', 'id', '({barcode}) {livro->titulo}','barcode asc' , $criteria_item_id );
        $retirada_usuario_id = new TDBCombo('retirada_usuario_id', 'biblioteca', 'Usuario', 'id', '{nome}','nome asc' , $criteria_retirada_usuario_id );
        $dt_devolucao = new TDate('dt_devolucao');
        $devolucao_final = new TDate('devolucao_final');
        $vencimento_ini = new TDate('vencimento_ini');
        $vencimento_ate = new TDate('vencimento_ate');
        $emprestimo_ini = new TDate('emprestimo_ini');
        $emprestimo_fim = new TDate('emprestimo_fim');

        $item_id->enableSearch();
        $retirada_usuario_id->enableSearch();

        $dt_devolucao->setMask('dd/mm/yyyy');
        $vencimento_ini->setMask('dd/mm/yyyy');
        $vencimento_ate->setMask('dd/mm/yyyy');
        $emprestimo_ini->setMask('dd/mm/yyyy');
        $emprestimo_fim->setMask('dd/mm/yyyy');
        $devolucao_final->setMask('dd/mm/yyyy');

        $dt_devolucao->setDatabaseMask('yyyy-mm-dd');
        $vencimento_ini->setDatabaseMask('yyyy-mm-dd');
        $vencimento_ate->setDatabaseMask('yyyy-mm-dd');
        $emprestimo_ini->setDatabaseMask('yyyy-mm-dd');
        $emprestimo_fim->setDatabaseMask('yyyy-mm-dd');
        $devolucao_final->setDatabaseMask('yyyy-mm-dd');

        $item_id->setSize('100%');
        $dt_devolucao->setSize(110);
        $vencimento_ini->setSize(110);
        $vencimento_ate->setSize(110);
        $emprestimo_ini->setSize(110);
        $emprestimo_fim->setSize(110);
        $devolucao_final->setSize(110);
        $retirada_usuario_id->setSize('100%');

        $row1 = $this->form->addFields([new TLabel("Livro", null, '14px', null, '100%'),$item_id],[new TLabel("Membro:", null, '14px', null, '100%'),$retirada_usuario_id]);
        $row1->layout = ['col-sm-6',' col-sm-6'];

        $row2 = $this->form->addFields([new TLabel("Data de devolução:", null, '14px', null, '100%'),$dt_devolucao,new TLabel("até", null, '14px', null),$devolucao_final],[new TLabel("Data de vencimento:", null, '14px', null, '100%'),$vencimento_ini,new TLabel("até", null, '14px', null),$vencimento_ate],[new TLabel("Data de empréstimo:", null, '14px', null, '100%'),$emprestimo_ini,new TLabel("até", null, '14px', null),$emprestimo_fim]);
        $row2->layout = [' col-sm-4',' col-sm-4',' col-sm-4'];

        // keep the form filled during navigation with session data
        $this->form->setData( TSession::getValue(__CLASS__.'_filter_data') );

        $btn_ongeneratehtml = $this->form->addAction("Gerar HTML", new TAction([$this, 'onGenerateHtml']), 'far:file-code #ffffff');
        $this->btn_ongeneratehtml = $btn_ongeneratehtml;
        $btn_ongeneratehtml->addStyleClass('btn-primary'); 

        $btn_ongeneratepdf = $this->form->addAction("Gerar PDF", new TAction([$this, 'onGeneratePdf']), 'far:file-pdf #d44734');
        $this->btn_ongeneratepdf = $btn_ongeneratepdf;

        $btn_ongeneratexls = $this->form->addAction("Gerar XLS", new TAction([$this, 'onGenerateXls']), 'far:file-excel #00a65a');
        $this->btn_ongeneratexls = $btn_ongeneratexls;

        $btn_ongeneratertf = $this->form->addAction("Gerar RTF", new TAction([$this, 'onGenerateRtf']), 'far:file-alt #324bcc');
        $this->btn_ongeneratertf = $btn_ongeneratertf;

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        $container->add(TBreadCrumb::create(["Relatórios","Retiradas"]));
        $container->add($this->form);

        parent::add($container);

    }

    public function onGenerateHtml($param = null) 
    {
        $this->onGenerate('html');
    }

    public function onGeneratePdf($param = null) 
    {
        $this->onGenerate('pdf');
    }

    public function onGenerateXls($param = null) 
    {
        $this->onGenerate('xls');
    }

    public function onGenerateRtf($param = null) 
    {
        $this->onGenerate('rtf');
    }

    /**
     * Register the filter in the session
     */
    public function getFilters()
    {
        // get the search form data
        $data = $this->form->getData();

        $filters = [];

        TSession::setValue(__CLASS__.'_filter_data', NULL);
        TSession::setValue(__CLASS__.'_filters', NULL);

        if (isset($data->item_id) AND ( (is_scalar($data->item_id) AND $data->item_id !== '') OR (is_array($data->item_id) AND (!empty($data->item_id)) )) )
        {

            $filters[] = new TFilter('item_id', '=', $data->item_id);// create the filter 
        }
        if (isset($data->retirada_usuario_id) AND ( (is_scalar($data->retirada_usuario_id) AND $data->retirada_usuario_id !== '') OR (is_array($data->retirada_usuario_id) AND (!empty($data->retirada_usuario_id)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE usuario_id = '{$data->retirada_usuario_id}')");// create the filter 
        }
        if (isset($data->dt_devolucao) AND ( (is_scalar($data->dt_devolucao) AND $data->dt_devolucao !== '') OR (is_array($data->dt_devolucao) AND (!empty($data->dt_devolucao)) )) )
        {

            $filters[] = new TFilter('dt_devolucao', '>=', $data->dt_devolucao);// create the filter 
        }
        if (isset($data->devolucao_final) AND ( (is_scalar($data->devolucao_final) AND $data->devolucao_final !== '') OR (is_array($data->devolucao_final) AND (!empty($data->devolucao_final)) )) )
        {

            $filters[] = new TFilter('dt_devolucao', '<=', $data->devolucao_final);// create the filter 
        }
        if (isset($data->vencimento_ini) AND ( (is_scalar($data->vencimento_ini) AND $data->vencimento_ini !== '') OR (is_array($data->vencimento_ini) AND (!empty($data->vencimento_ini)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_vencimento >= '{$data->vencimento_ini}')");// create the filter 
        }
        if (isset($data->vencimento_ate) AND ( (is_scalar($data->vencimento_ate) AND $data->vencimento_ate !== '') OR (is_array($data->vencimento_ate) AND (!empty($data->vencimento_ate)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_vencimento <= '{$data->vencimento_ate}')");// create the filter 
        }
        if (isset($data->emprestimo_ini) AND ( (is_scalar($data->emprestimo_ini) AND $data->emprestimo_ini !== '') OR (is_array($data->emprestimo_ini) AND (!empty($data->emprestimo_ini)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_emprestimo >= '{$data->emprestimo_ini}')");// create the filter 
        }
        if (isset($data->emprestimo_fim) AND ( (is_scalar($data->emprestimo_fim) AND $data->emprestimo_fim !== '') OR (is_array($data->emprestimo_fim) AND (!empty($data->emprestimo_fim)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_emprestimo <= '{$data->emprestimo_fim}')");// create the filter 
        }

        // fill the form with data again
        $this->form->setData($data);

        // keep the search data in the session
        TSession::setValue(__CLASS__.'_filter_data', $data);

        return $filters;
    }

    public function onGenerate($format)
    {
        try
        {
            $filters = $this->getFilters();
            // open a transaction with database 'biblioteca'
            TTransaction::open(self::$database);
            $param = [];
            // creates a repository for ItemRetirada
            $repository = new TRepository(self::$activeRecord);
            // creates a criteria
            $criteria = new TCriteria;

            $criteria->setProperties($param);

            if ($filters)
            {
                foreach ($filters as $filter) 
                {
                    $criteria->add($filter);       
                }
            }

            // load the objects according to criteria
            $objects = $repository->load($criteria, FALSE);

            if ($objects)
            {
                $widths = array(200,200,200,200,200,200,200,200,200);
                $reportExtension = 'pdf';
                switch ($format)
                {
                    case 'html':
                        $tr = new TTableWriterHTML($widths);
                        $reportExtension = 'html';
                        break;
                    case 'xls':
                        $tr = new TTableWriterXLS($widths);
                        $reportExtension = 'xls';
                        break;
                    case 'pdf':
                        $tr = new TTableWriterPDF($widths, 'L', 'A4');
                        $reportExtension = 'pdf';
                        break;
                    case 'htmlPdf':
                        $reportExtension = 'pdf';
                        $tr = new BTableWriterHtmlPDF($widths, 'L', 'A4');
                        break;
                    case 'rtf':
                        if (!class_exists('PHPRtfLite_Autoloader'))
                        {
                            PHPRtfLite::registerAutoloader();
                        }
                        $reportExtension = 'rtf';
                        $tr = new TTableWriterRTF($widths, 'L', 'A4');
                        break;
                }

                if (!empty($tr))
                {
                    // create the document styles
                    $tr->addStyle('title', 'Helvetica', '10', 'B',   '#000000', '#dbdbdb');
                    $tr->addStyle('datap', 'Arial', '10', '',    '#333333', '#f0f0f0');
                    $tr->addStyle('datai', 'Arial', '10', '',    '#333333', '#ffffff');
                    $tr->addStyle('header', 'Helvetica', '16', 'B',   '#5a5a5a', '#6B6B6B');
                    $tr->addStyle('footer', 'Helvetica', '10', 'B',  '#5a5a5a', '#A3A3A3');
                    $tr->addStyle('break', 'Helvetica', '10', 'B',  '#ffffff', '#9a9a9a');
                    $tr->addStyle('total', 'Helvetica', '10', 'I',  '#000000', '#c7c7c7');
                    $tr->addStyle('breakTotal', 'Helvetica', '10', 'I',  '#000000', '#c6c8d0');

                    // add titles row
                    $tr->addRow();
                    $tr->addCell("Livro", 'left', 'title');
                    $tr->addCell("Autor", 'left', 'title');
                    $tr->addCell("Edição", 'left', 'title');
                    $tr->addCell("Classificação", 'left', 'title');
                    $tr->addCell("Código barras", 'left', 'title');
                    $tr->addCell("Membro", 'left', 'title');
                    $tr->addCell("Emprestimo", 'left', 'title');
                    $tr->addCell("Vencimento", 'left', 'title');
                    $tr->addCell("Devolução", 'left', 'title');

                    $grandTotal = [];
                    $breakTotal = [];
                    $breakValue = null;
                    $firstRow = true;

                    // controls the background filling
                    $colour = false;                
                    foreach ($objects as $object)
                    {
                        $style = $colour ? 'datap' : 'datai';

                        $firstRow = false;

                        $object->retirada->dt_emprestimo = call_user_func(function($value, $object, $row) 
                        {
                            if(!empty(trim((string) $value)))
                            {
                                try
                                {
                                    $date = new DateTime($value);
                                    return $date->format('d/m/Y');
                                }
                                catch (Exception $e)
                                {
                                    return $value;
                                }
                            }
                        }, $object->retirada->dt_emprestimo, $object, null);

                        $object->retirada->dt_vencimento = call_user_func(function($value, $object, $row) 
                        {
                            if(!empty(trim((string) $value)))
                            {
                                try
                                {
                                    $date = new DateTime($value);
                                    return $date->format('d/m/Y');
                                }
                                catch (Exception $e)
                                {
                                    return $value;
                                }
                            }
                        }, $object->retirada->dt_vencimento, $object, null);

                        $object->dt_devolucao = call_user_func(function($value, $object, $row) 
                        {
                            if(!empty(trim((string) $value)))
                            {
                                try
                                {
                                    $date = new DateTime($value);
                                    return $date->format('d/m/Y');
                                }
                                catch (Exception $e)
                                {
                                    return $value;
                                }
                            }
                        }, $object->dt_devolucao, $object, null);

                        $tr->addRow();

                        $tr->addCell($object->item->livro->titulo, 'left', $style);
                        $tr->addCell($object->item->livro->autor->nome, 'left', $style);
                        $tr->addCell($object->item->livro->edicao, 'left', $style);
                        $tr->addCell($object->item->livro->classificacao->descricao, 'left', $style);
                        $tr->addCell($object->item->barcode, 'left', $style);
                        $tr->addCell($object->retirada->usuario->nome, 'left', $style);
                        $tr->addCell($object->retirada->dt_emprestimo, 'left', $style);
                        $tr->addCell($object->retirada->dt_vencimento, 'left', $style);
                        $tr->addCell($object->dt_devolucao, 'left', $style);

                        $colour = !$colour;

                    }

                    $file = 'report_'.uniqid().".{$reportExtension}";
                    // stores the file
                    if (!file_exists("app/output/{$file}") || is_writable("app/output/{$file}"))
                    {
                        $tr->save("app/output/{$file}");
                    }
                    else
                    {
                        throw new Exception(_t('Permission denied') . ': ' . "app/output/{$file}");
                    }

                    parent::openFile("app/output/{$file}");

                    // shows the success message
                    new TMessage('info', _t('Report generated. Please, enable popups'));
                }
            }
            else
            {
                new TMessage('error', _t('No records found'));
            }

            // close the transaction
            TTransaction::close();
        }
        catch (Exception $e) // in case of exception
        {
            // shows the exception error message
            new TMessage('error', $e->getMessage());
            // undo all pending operations
            TTransaction::rollback();
        }
    }

    public function onShow($param = null)
    {

    }


}

