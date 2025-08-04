@extends('layouts.app')
@section('title',"Change Password")
@section('content')
<x-card>
    <form method="post" action="{{ route('password.update') }}" class="tw-mt-6 tw-space-y-6" id="changepassword">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="tw-mt-1 tw-block tw-w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="tw-mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="tw-mt-1 tw-block tw-w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="tw-mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="tw-mt-1 tw-block tw-w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="tw-mt-2" />
        </div>

        <div class="tw-flex tw-items-center tw-gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            <x-cancel-button href="{{route('dashboard')}}" >{{ __('Cancel') }}</x-cancel-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="tw-text-sm tw-text-gray-600 dark:tw-text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</x-card>

@endsection
@push('script')
{!! JsValidator::formRequest('App\Http\Requests\ChangePassword','#changepassword') !!}
<script>
    $(document).ready(function () {
    @if (session('success'))
    Swal.fire({
        position: "center",
        icon: "success",
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 1500
      });
    @endif
    @if (session('error'))
        Swal.fire({
            position: "center",
            icon: "error",
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 1500
        });
    @endif
})
</script>

@endpush
