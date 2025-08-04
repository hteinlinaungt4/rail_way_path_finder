@extends('layouts.app')
@section('title',"Station Create Form")
@section('station', 'active')

@section('content')
<x-card>

    <form method="post" action="{{ route('station.store') }}" class="tw-mt-6 tw-space-y-6" id="StationCreate">
        @csrf

        <div>
            <x-input-label for="title" value="Title" />
            <x-text-input id="title" name="title" type="text" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="description" value="Description" />
            <textarea name="description" id="description" rows="2"
            class="tw-mt-1 tw-block tw-w-full tw-border-gray-300  focus:tw-border-indigo-500 dark:focus:tw-border-indigo-600 focus:tw-ring-indigo-500  tw-rounded-md tw-shadow-sm"></textarea>        </div>
        <div>
        <div class="tw-mb-5">
            <x-input-label for="location" value="Location" />
            <x-text-input id="location" name="location" type="text" class="location tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div class="mapContainer tw-my-5">

        </div>

        <div class="tw-flex tw-items-center tw-gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-cancel-button href="{{ route('station.index') }}">{{ __('Cancel') }}</x-cancel-button>
        </div>
        {{-- <div class="mapContainer">

        </div> --}}
    </form>
</x-card>

@endsection
@push('script')
{!! JsValidator::formRequest('App\Http\Requests\StationStoreRequest','#StationCreate') !!}
<script>
   $(document).ready(function () {
    $('.location').leafletLocationPicker({
        mapContainer : '.mapContainer',
        height : 400,
        alwaysOpen : true,
        map:{
            center : [16.781040,96.161935],
            zoom : 15
        }
    });
   })
</script>

@endpush
