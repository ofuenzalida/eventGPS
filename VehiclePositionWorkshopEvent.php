<?php

    namespace App\Events;

    use App\Libraries\GpsVehicleLibrary;
    use App\Models\Bsa\Pgsql\GpsBsa\TicketModel;
    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
    use Illuminate\Foundation\Events\Dispatchable;
    use Illuminate\Queue\SerializesModels;


    class VehiclePositionWorkshopEvent implements ShouldBroadcast
    {
        use Dispatchable, InteractsWithSockets, SerializesModels;

        public $message;
        public $plants_id;

        /**
         * Create a new event instance.
         *
         * @return void
         */
        public function __construct($vehicle)
        {
            $t                       = new \stdClass();
            $t->id                   = $vehicle->id;
            $t->latitude             = $vehicle->latitude;
            $t->longitude            = $vehicle->longitude;
            $t->speed                = $vehicle->speed;
            $t->course               = $vehicle->course;
            $t->name                 = $vehicle->name;
            $t->latest_positions     = (isset($vehicle->latest_positions) ? '[{"lat" : '.str_replace(';', '},{"lat": ', str_replace('/', ', "lng": ', $vehicle->latest_positions))."}]" : []);
            $t->latest_positions_new = $vehicle->latest_positions_new;

            $gpsVehicleLibrary = new GpsVehicleLibrary();
            $icon              = $gpsVehicleLibrary->iconVehicle($vehicle);
            $t->icon_map       = $icon->icon_map;
            $t->icon_bar       = $icon->icon_bar;
            $t->icon_az_map    = $icon->icon_az_map;
            $t->icon_az_bar    = $icon->icon_az_bar;
            $t->ticket         = TicketModel::select([
                'id',
                'vehicle_unit_code',
                't_m_tp_sd_a_full_address',
                't_m_tp_sj_a_postal_code',
                't_m_tp_ji_ticket_code',
                't_m_tp_sj_id',
                't_m_tp_sj_a_full_address',
                't_m_tp_ji_t_m_tp_ji_ticket_qty',
            ])
                                            ->where('vehicles_id', $vehicle->id)
                                            ->whereIn('coverage_within', [
                                                0,
                                                1,
                                                2,
                                            ])
                                            ->where('alert_geofence', TRUE)
                                            ->where('alert_device', TRUE)
                                            ->orderBy('created_at', 'DESC')
                                            ->first();
            $this->plants_id   = $vehicle->plants_id;
            $this->message     = $t;

        }

        /**
         * Get the channels the event should broadcast on.
         *
         * @return \Illuminate\Broadcasting\Channel|array
         */
        public function broadcastOn()
        {
            return new Channel('BSA_PROD_MOVE_vehicle-position-workshop_'.$this->plants_id);
        }
    }
