<?php

    namespace App\Events;

    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class TicketStateEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;
        public $plants_id;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($ticket = NULL, $color = NULL)
        {
            $t = new \stdClass();
            /**
             * $t->id                    = $ticket->id;
             * $t->state                 = $ticket->state;
             * $t->vehicles_id           = $ticket->vehicles_id;
             * $t->vehicle_unit_code     = $ticket->vehicle_unit_code;
             * $t->polygon_color         = (is_null($color) ? $ticket->polygon_color : $color);
             * $t->polygon               = $ticket->polygon;
             * $t->polygon_color_border  = $ticket->polygon_color_border;
             * $t->polygon_color_tag     = $ticket->polygon_color_tag;
             * $t->plants_id             = $ticket->plants_id;
             * $t->t_m_tp_ji_ticket_code = $ticket->t_m_tp_ji_ticket_code;
             */
            $t               = $ticket;
            $this->plants_id = $ticket->plants_id;
            $this->message   = $t;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            //return new PrivateChannel('BSA_PROD_MOVE_channel-name');
            return new Channel('BSA_PROD_MOVE_ticket-state_'.$this->plants_id);
        }
    }
