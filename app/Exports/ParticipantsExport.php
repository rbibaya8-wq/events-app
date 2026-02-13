<?php

namespace App\Exports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Event;


class ParticipantsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $event;

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function collection()
    {
        return Participant::all();
    }
}
