<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Speaker;

class EventSpeakerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $events = Event::all();
        $speakers = Speaker::all();

        foreach ($events as $event) {
            $event->speakers()->attach(
                $speakers->random(2),
                ['topic' => 'Sujet '.$event->id]
            );
        }
    }
}
