<?php

    namespace App\Events;

    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class SosMessageEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;
        public $plants_id;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($sos = NULL)
        {
            $t               = new \stdClass();
            $t->id           = $sos->id;
            $t->vehicles_id  = $sos->vehicles_id;
            $t->plants_id    = $sos->plants_id;
            $t->drivers_id   = $sos->drivers_id;
            $t->latitude     = $sos->latitude;
            $t->longitude    = $sos->longitude;
            $t->description  = $sos->description;
            $t->type_message = $sos->type_message;
            $t->created_at   = $sos->created_at;
            $this->plants_id = $sos->plants_id;
            $this->message   = $t;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            return new Channel('BSA_PROD_MOVE_sos-message_'.$this->plants_id);
        }
    }
