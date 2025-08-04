@extends('layouts.app')
@section('title',"Dashboard")
@section('dashboard', 'active')

@section('content')
<x-card>
   <div class="tw-flex tw-justify-center tw-items-center">
    <img src="{{asset('images/Control Panel-bro.svg')}}" class="tw-w-4/12" alt="">
   </div>
   <p class="tw-text-center tw-text-gray-600">Welcome to {{config('app.name')}}</p>
</x-card>

@endsection
