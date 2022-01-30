<?php

    namespace App\Events;

    use App\Models\PlantModel;
    use App\Models\PlantXGeofenceModel;
    use App\Models\TruckXGpsModel;
    use App\Models\Web\DeviceModel;
    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;

    class TicketProcesadosEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($message)
        {
            $cantidad_ticket_procesados            = PlantXGeofenceModel::withTrashed()
                                                                        ->count();  // ticket recibidos
            $cantidad_plantas                      = PlantModel::all()
                                                               ->count();
            $cantidad_dispositivos                 = DeviceModel::where('name', 'like', 'MX-%')
                                                                ->orWhere('name', 'like', 'T-%')
                                                                ->count();
            $cantidad_camiones                     = TruckXGpsModel::where('owner_name', 'BSA')
                                                                   ->count();
            $arreglo                               = [];
            $arreglo['cantidad_ticket_procesados'] = $cantidad_ticket_procesados;
            $arreglo['cantidad_plantas']           = $cantidad_plantas;
            $arreglo['cantidad_dispositivos']      = $cantidad_dispositivos;
            $arreglo['cantidad_camiones']          = $cantidad_camiones;
            $this->message                         = $arreglo;
        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            //return new Channel('BSA_PROD_MOVE_cantidad-ticket-procesados');
            return new Channel('BSA_PROD_MOVE_panel-1-dashboard');
        }
    }
