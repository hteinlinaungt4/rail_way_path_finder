<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $origin_station = $request->origin_station_slug ? $this->stations->where('slug',$request->origin_station_slug)->first() : $this->stations->first();
        $destination_station = $request->destination_station_slug ? $this->stations->where('slug',$request->destination_station_slug)->first() : $this->stations->last();

        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'direction' => $this->ascrDirection,
            'text' => $origin_station->title . ' ('.$origin_station->pivot->time.' ) ' . $destination_station->title . ' ('.$destination_station->pivot->time.' ) ',
            'icon' => asset('api_icons/route.png')
        ];
    }
}
