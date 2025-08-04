<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Repositories\RouteRepository;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $routes = json_decode(file_get_contents(public_path('json/route.json')));
        foreach ($routes as $route_item) {

            $time = $route_item->departure_time;
            $schedules = [];
            foreach ($route_item->stations as $station) {
                $schedules[$station] = [
                    'time' => $time,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
                $time  = Carbon::parse($time)->addMinutes(5)->format('H:i:s');
            }


            $route=(new RouteRepository())->create([
                'slug' => Str::slug($route_item->title).'_'.Str::random(6),
                'title' => $route_item->title,
                'description' => $route_item->description,
                'direction' => $route_item->direction
            ]);

            $route->stations()->sync(
                $schedules
            );
        }
    }
}
