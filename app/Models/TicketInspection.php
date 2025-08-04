<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'ticket_inspector_id',
        'route_id',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
    public function ticketInspector()
    {
        return $this->belongsTo(TicketInspector::class);
    }
    public function route(){
        return $this->belongsTo(Route::class);
    }
}
