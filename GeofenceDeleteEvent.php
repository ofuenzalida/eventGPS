<?php

    namespace App\Events;

    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class GeofenceDeleteEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;
        public $plant_id;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($ticket)
        {
            $t                                 = new \stdClass();
            $t->id                             = $ticket->id;
            $t->t_m_tp_sj_id                   = $ticket->t_m_tp_sj_id;
            $t->t_m_tp_ji_ticket_code          = $ticket->t_m_tp_ji_ticket_code;
            $t->t_m_tp_sj_a_postal_code        = $ticket->t_m_tp_sj_a_postal_code;
            $t->t_m_tp_ji_t_m_tp_ji_ticket_qty = $ticket->t_m_tp_ji_t_m_tp_ji_ticket_qty;
            $t->latitude                       = $ticket->latitude;
            $t->longitude                      = $ticket->longitude;
            $t->name                           = $ticket->name;
            $t->polygon_color                  = $ticket->polygon_color;
            $t->polygon_color_border           = $ticket->polygon_color_border;
            $t->polygon_color_tag              = $ticket->polygon_color_tag;
            $this->plant_id                    = $ticket->plants_id;
            $this->message                     = $t;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            return new Channel('BSA_PROD_MOVE_ticket-delete_'.$this->plant_id);
        }
    }
