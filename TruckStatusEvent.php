<?php

    namespace App\Events;

    use App\Models\GpsJob\Ticket\TicketModel;
    use App\Models\GpsJob\Vehicle\VehicleModel;
    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class TruckStatusEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($message = NULL)
        {

            $date_today = date('Y-m-d');
            $test       = rand(1, 9);
            $date_today = '2020-01-0'.$test;
            $trucks     = VehicleModel::where('owner_name', 'BSA')
                                      ->orderBy('created_at', 'desc')
                                      ->limit(10)
                                      ->get();
            $data       = [];
            foreach($trucks as $truck)
            {
                $t             = new \stdClass();
                $t->truck_code = $truck->truck_code;
                //$t->plant_code        = $truck->plant_code;
                //$t->state             = $truck->state;
                //$t->plant             = new \stdClass();
                //$t->plant->name       = (isset($truck->plant->name) ? $truck->plant->name : '');
                $t->created_at = $truck->created_at;
                //$t->num_guia = $truck->num_guia;
                //$t->tamano_carga = $truck->tamano_carga;
                $data[$t->truck_code] = $t;
            }
            $this->message = $data;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            //return new PrivateChannel('BSA_PROD_MOVE_channel-name');
            return new Channel('BSA_PROD_MOVE_truck-status');
        }
    }
