@extends('layouts.app')
@section('title',"Users Edit Form")
@section('user', 'active')

@section('content')
<x-card>

    <form method="POST"  action="{{ route('user.update',$user) }}" class="tw-mt-6 tw-space-y-6" id="UserEdit">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" name="name" value="{{old('name',$user->name)}}" type="text" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" value="{{old('email',$user->email)}}" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" class="tw-mt-1 tw-block tw-w-full"  />
        </div>
        <div class="tw-flex tw-items-center tw-gap-4">
            <x-primary-button>{{ __('Update') }}</x-primary-button>
            <x-cancel-button href="{{ route('user.index') }}">{{ __('Cancel') }}</x-cancel-button>
        </div>
    </form>
</x-card>

@endsection
@push('script')
{!! JsValidator::formRequest('App\Http\Requests\UserUpdateRequest','#UserEdit') !!}

@endpush
