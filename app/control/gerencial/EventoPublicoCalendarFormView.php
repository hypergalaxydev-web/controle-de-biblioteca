<?php
/**
 * EventoPublicoCalendarForm Form
 * @author  <your name here>
 */
class EventoPublicoCalendarFormView extends TPage
{
    private $fc;

    /**
     * Page constructor
     */
    public function __construct($param = null)
    {
        parent::__construct();

        $this->fc = new TFullCalendar(date('Y-m-d'), 'month');
        $this->fc->enableDays([0,1,2,3,4,5,6]);
        $this->fc->setReloadAction(new TAction(array($this, 'getEvents'), $param));
        $this->fc->setEventClickAction(new TAction(array('EventoPublicoCalendarForm', 'onEdit')));
        $this->fc->setCurrentView('month');
        $this->fc->setTimeRange('00:00', '23:00');
        $this->fc->setOption('slotTime', "01:00:00");
        $this->fc->setOption('slotDuration', "01:00:00");
        $this->fc->setOption('slotLabelInterval', 60);

        $this->fc->enableFullHeight();

        parent::add( $this->fc );
    }

    /**
     * Output events as an json
     */
    public static function getEvents($param=NULL)
    {
        $return = array();
        try
        {
            TTransaction::open('biblioteca');

            $criteria = new TCriteria(); 

            $criteria->add(new TFilter('inicio', '<=', substr($param['end'], 0, 10).' 23:59:59'));
            $criteria->add(new TFilter('fim', '>=', substr($param['start'], 0, 10).' 00:00:00'));

            $events = Evento::getObjects($criteria);

            if ($events)
            {
                foreach ($events as $event)
                {
                    $event_array = $event->toArray();
                    $event_array['start'] = str_replace( ' ', 'T', $event_array['inicio']);
                    $event_array['end'] = str_replace( ' ', 'T', $event_array['fim']);
                    $event_array['id'] = $event->id;
                    $event_array['color'] = $event->render("{cor}");
                    $event_array['title'] = $event->render(" {titulo} ");

                    $return[] = $event_array;
                }
            }
            TTransaction::close();
            echo json_encode($return);
        }
        catch (Exception $e)
        {
            new TMessage('error', $e->getMessage());
        }
    }

    /**
     * Reconfigure the callendar
     */
    public function onReload($param = null)
    {
        if (isset($param['view']))
        {
            $this->fc->setCurrentView($param['view']);
        }

        if (isset($param['date']))
        {
            $this->fc->setCurrentDate($param['date']);
        }
    }

}

