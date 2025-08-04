<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class TicketPricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'direction',
        'price',
        'offer_quantity',
        'remain_quantity',
        'started_at',
        'ended_at'
    ];

    protected function acsrType(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                switch ($attributes['type']) {
                    case 'one_time_ticket':
                        $text = 'One Time Ticket';
                        $color = '2563eb';
                        break;
                    case 'one_month_ticket':
                        $text = 'One Month Ticket';
                        $color = 'e11d48';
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
                        $color = 'dc2626';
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
}
