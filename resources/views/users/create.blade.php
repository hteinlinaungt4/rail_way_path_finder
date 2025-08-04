@extends('layouts.app')
@section('title',"Users Create Form")
@section('user', 'active')

@section('content')
<x-card>

    <form method="post" action="{{ route('user.store') }}" class="tw-mt-6 tw-space-y-6" id="UserCreate">
        @csrf

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" name="name" type="text" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div class="tw-flex tw-items-center tw-gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-cancel-button href="{{ route('user.index') }}">{{ __('Cancel') }}</x-cancel-button>
        </div>
    </form>
</x-card>

@endsection
@push('script')
{!! JsValidator::formRequest('App\Http\Requests\UserStoreRequest','#UserCreate') !!}

@endpush
