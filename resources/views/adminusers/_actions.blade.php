<x-editbutton href="{{ route('adminuser.edit', $adminuser->id) }}">
    <i class="fas fa-edit"></i>
</x-editbutton>
@if (Auth::guard('admin_user')->user()->id != $adminuser->id)
    <x-deletebutton href="#" class="delete-btn" data-url="{{route('adminuser.destroy',$adminuser->id)}}">
        <i class="fas fa-trash"></i>
    </x-deletebutton>
@endif
