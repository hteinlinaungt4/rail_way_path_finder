<?php

namespace App\Models;

use App\Models\User;
use App\Models\TicketPricing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Ticket extends Model
{
    use HasFactory;
    protected $fillable=[
        'ticket_number',
        'user_id',
        'ticket_pricing_id',
        'type',
        'direction',
        'price',
        'valid_at',
        'expire_at',
    ];

    public function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function ticketPricing(){
        return $this->belongsTo(TicketPricing::class,'ticket_pricing_id','id');
    }

    protected function acsrDirection(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['direction']) {
                    case 'clockwise':
                        $text = 'Clockwise';
                        $color = '2563eb';
                        break;
                    case 'anticlockwise':
                        $text = 'Anticlockwise';
                        $color = 'e11d48';
                        break;
                    case 'both':
                        $text = 'Both';
                        $color = 'f59e0b';
                        break;
                    default:
                        $text = '';
                        $color = '';
                        break;
                }
                return [
                    'text' => $text,
                    'color' => $color
                ];
            }
        );
    }

    protected function acsrType(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['type']) {
                    case 'one_time_ticket':
                        $text = 'One Time Ticket';
                        $color = '2563eb';
                        $icon = asset('api_icons/one-time-ticket.png');
                        break;
                    case 'one_month_ticket':
                        $text = 'One Month Ticket';
                        $color = '10b981';
                        $icon = asset('api_icons/one-month-ticket.png');
                        break;
                    default:
                        $text = '';
                        $color = '';
                        $icon = '';
                        break;
                }
                return [
                    'text' => $text,
                    'color' => $color,
                    'icon' => $icon,
                ];
            }
        );
    }

}
