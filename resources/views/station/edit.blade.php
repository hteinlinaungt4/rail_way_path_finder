@extends('layouts.app')
@section('title',"Station Edit Form")
@section('station', 'active')

@section('content')
<x-card>
    <form method="POST" action="{{ route('station.update',$station) }}" class="tw-mt-6 tw-space-y-6" id="StationEdit">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="title" value="Title" />
            <x-text-input id="title" name="title" value="{{old('title',$station->title)}}" type="text" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="description" value="Description" />
            <x-text-input id="description" name="description" type="text" value="{{old('description',$station->description)}}" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div class="tw-mb-5">
            <x-input-label for="location" value="Location" />
            <x-text-input id="location" name="location" type="text" class="location tw-mt-1 tw-block tw-w-full" value="{{old('location',$station->latitude . ',' . $station->longitude)}}" />
        </div>
        <div class="mapContainer tw-my-5">

        </div>

        <div class="tw-flex tw-items-center tw-gap-4">
            <x-primary-button>{{ __('Update') }}</x-primary-button>
            <x-cancel-button href="{{ route('station.index') }}">{{ __('Cancel') }}</x-cancel-button>
        </div>
    </form>
</x-card>

@endsection
@push('script')
{!! JsValidator::formRequest('App\Http\Requests\StationUpdateRequest','#StationEdit') !!}
<script>
    $(document).ready(function () {
     $('#location').leafletLocationPicker({
         mapContainer : '.mapContainer',
         height : 400,
         alwaysOpen : true,
         map:{
             center : [{{$station->latitude}},{{$station->longitude}}],
             zoom : 15
         }
     });
    })
 </script>
@endpush
