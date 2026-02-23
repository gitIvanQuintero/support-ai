<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Response;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            [
                'user_id'     => 3,
                'category_id' => 1,
                'title'       => 'Mi internet no funciona',
                'description' => 'Desde esta mañana no tengo conexión a internet.',
                'status'      => 'open',
                'priority'    => 'high',
            ],
            [
                'user_id'     => 3,
                'category_id' => 2,
                'title'       => 'Cobro incorrecto en factura',
                'description' => 'Me cobraron dos veces el mes de enero.',
                'status'      => 'in_progress',
                'priority'    => 'medium',
            ],
            [
                'user_id'     => 3,
                'category_id' => 4,
                'title'       => 'Consulta general',
                'description' => '¿Cuáles son los horarios de atención?',
                'status'      => 'closed',
                'priority'    => 'low',
            ],
        ];

        foreach ($tickets as $data) {
            $ticket = Ticket::create($data);

            // Respuesta del agente
            Response::create([
                'ticket_id'      => $ticket->id,
                'user_id'        => 2,
                'body'           => 'Hola, estamos revisando tu caso.',
                'is_ai_generated' => false,
            ]);
        }
    }
}
