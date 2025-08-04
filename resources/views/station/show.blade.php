@extends('layouts.app')
@section('title',"Station Details")
@section('station', 'active')

@section('content')
<x-card>
    <table class="tw-w-full">
        <tbody>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Title</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$station->title}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Description</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$station->description}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Created_at</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$station->created_at}}</td>
            </tr>
            <tr>
                <td class="text-left tw-text-lg" style="width:45%">Updated_at</td>
                <td style="width:10%">...</td>
                <td class="text-right" style="width:45%">{{$station->updated_at}}</td>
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
        var latitude = "{{ $station->latitude }}";
        var longitude = "{{ $station->longitude }}";

        var map = L.map('map').setView([latitude, longitude], 15);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        L.marker([latitude, longitude]).addTo(map)
            .bindPopup('{{$station->title}}')
            .openPopup();
    })
</script>

@endpush

