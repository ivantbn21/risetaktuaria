<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Event::where('user_id', auth()->id())->orderBy('event_date')->get();
    }

    public function headings(): array
    {
        return ['Title', 'Description', 'Event Date', 'Created At'];
    }

    public function map($event): array
    {
        return [
            $event->title,
            $event->description ?? '-',
            $event->event_date->format('Y-m-d H:i:s'),
            $event->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
