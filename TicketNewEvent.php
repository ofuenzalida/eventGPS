<?php

    namespace App\Events;

    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class TicketNewEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;
        public $plants_id;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($ticket)
        {
            $this->plants_id = $ticket->plants_id;
            $t               = $ticket;
            $this->message   = $t;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            return new Channel('BSA_PROD_MOVE_ticket-new_'.$this->plants_id);
        }
    }
