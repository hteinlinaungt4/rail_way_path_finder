@extends('layouts.app')
@section('title',"Route Details")
@section('route', 'active')

@section('content')
<x-card>
    <table class="tw-w-full">
        <tbody>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Title</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$route->title}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Description</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$route->description}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Direction</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%"><span style="color:#{{$route->ascrDirection['color']}}">{{$route->ascrDirection['text']}}</span></td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Created at</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$route->created_at}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Updated at</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$route->updated_at}}</td>
            </tr>


        </tbody>
    </table>
   <div class="tw-my-5">
    <h3 class="tw-font-bold">Location</h3>
    <div id="map" class="tw-w-full tw-h-96" >
    </div>

   </div>
</x-card>

@endsection
@push('script')
<script>
    $(document).ready(function () {
        var myIcon = L.icon({
            iconUrl: '{{asset('images/station-marker.png')}}',
            iconSize: [35, 35],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32],
        });

        var stations = @json($route->stations);

        var map = L.map('map').setView([16.781040,96.161935], 12);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

      stations.forEach(function (item) {
        L.marker([item['latitude'], item['longitude']],{icon: myIcon}).addTo(map)
            .bindPopup(`${item["title"]} - ${item['pivot']['time']}`)
            .openPopup();
      });
    })
</script>

@endpush

