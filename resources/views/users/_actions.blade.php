<x-editbutton href="{{ route('user.edit', $user->id) }}">
    <i class="fas fa-edit"></i>
</x-editbutton>
    <x-deletebutton href="#" class="delete-btn" data-url="{{route('user.destroy',$user->id)}}">
        <i class="fas fa-trash"></i>
    </x-deletebutton>
