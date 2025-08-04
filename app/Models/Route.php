<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Route extends Model
{
    use HasFactory;

    protected $fillable =['slug','title','description','direction'];

    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class,'route_stations','route_id','station_id')->withPivot('route_id','station_id','time');
    }


    protected function ascrDirection(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes){
                switch ($attributes['direction']) {
                    case 'clockwise':
                        $text = 'Clockwise';
                        $color = '16a34a';
                        $icon = asset('api_icons/route.png');
                        break;
                    case 'anticlockwise':
                        $text = 'Anticlockwise';
                        $color = 'dc2626';
                        $icon = asset('api_icons/route.png');
                        break;
                    default:
                        $text = '';
                        $color = 'dc2626';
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
