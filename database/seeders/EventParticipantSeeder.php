<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Participant;

class EventParticipantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $events = Event::all();
        $participants = Participant::all();

        foreach ($events as $event) {
            $event->participants()->attach(
                $participants->random(3),
                ['registered_at' => now()]
            );
        }   
    }
}
