<?php

class ItemBarCode extends TPage
{
    private static $database = 'biblioteca';
    private static $activeRecord = 'Item';
    private static $primaryKey = 'id';
    private static $formName = 'formBarcode_Item';

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct($param = null)
    {
        parent::__construct();

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);

        // define the form title
        $this->form->setFormTitle("Etiquetas");

        $criteria_livro_id = new TCriteria();

        $livro_id = new TDBMultiSearch('livro_id', 'biblioteca', 'Livro', 'id', 'titulo','titulo asc' , $criteria_livro_id );

        $livro_id->setSize('100%', 250);
        $livro_id->setMinLength(2);
        $livro_id->setMask('{titulo}');

        $row1 = $this->form->addFields([new TLabel("Livro:", null, '14px', null, '100%'),$livro_id]);
        $row1->layout = [' col-sm-12'];

        // keep the form filled during navigation with session data
        $this->form->setData( TSession::getValue(__CLASS__.'_filter_data') );

        $btn_ongenerate = $this->form->addAction("Gerar", new TAction([$this, 'onGenerate']), 'fas:cog #ffffff');
        $this->btn_ongenerate = $btn_ongenerate;
        $btn_ongenerate->addStyleClass('btn-primary'); 

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(TBreadCrumb::create(["Catálogo","Etiquetas"]));
        $container->add($this->form);

        parent::add($container);

    }

    public function onGenerate($param)
    {
        try 
        {
            TTransaction::open(self::$database);

            $data = $this->form->getData();
            $criteria = new TCriteria();

            if (isset($data->livro_id) AND ( (is_scalar($data->livro_id) AND $data->livro_id !== '') OR (is_array($data->livro_id) AND (!empty($data->livro_id)) )) ) 
            {

                $criteria->add(new TFilter('livro_id', '=', $data->livro_id));
            }

            TSession::setValue(__CLASS__.'_filter_data', $data);

            $properties = [];

            $properties['leftMargin']    = 10; // Left margin
            $properties['topMargin']     = 10; // Top margin
            $properties['labelWidth']    = 32; // Label width in mm
            $properties['labelHeight']   = 28; // Label height in mm
            $properties['spaceBetween']  = 4;  // Space between labels
            $properties['rowsPerPage']   = 10;  // Label rows per page
            $properties['colsPerPage']   = 3;  // Label cols per page
            $properties['fontSize']      = 12; // Text font size
            $properties['barcodeHeight'] = 9; // Barcode Height
            $properties['imageMargin']   = 0;
            $properties['barcodeMethod'] = 'CODABAR';

            $label  = "<b>{livro->titulo} </b>
{livro->numero_chamada}
#barcode#
{barcode}";

            $bcgen = new AdiantiBarcodeDocumentGenerator('p', 'A4');
            $bcgen->setProperties($properties);
            $bcgen->setLabelTemplate($label);

            $class = self::$activeRecord;

            $objects = $class::getObjects($criteria);

            if ($objects)
            {
                foreach ($objects as $object)
                {

                    $bcgen->addObject($object);
                }

                $filename = 'tmp/barcode_'.uniqid().'.pdf';

                $bcgen->setBarcodeContent('{barcode}');
                $bcgen->generate();
                $bcgen->save($filename);

                parent::openFile($filename);
                new TMessage('info', _t('Barcodes successfully generated'));
            }
            else
            {
                new TMessage('info', _t('No records found'));   
            }

            TTransaction::close();

            $this->form->setData($data);

        } 
        catch (Exception $e) 
        {
            $this->form->setData($data);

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

