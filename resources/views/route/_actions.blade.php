<div class="tw-flex tw-justify-center tw-space-x-3">
        <x-infobutton  href="{{ route('route.show', $route->id) }}">
            <i class="fas fa-info-circle"></i>
        </x-infobutton>
        <x-editbutton href="{{ route('route.edit', $route->id) }}">
            <i class="fas fa-edit"></i>
        </x-editbutton>
        <x-deletebutton href="#" class="delete-btn" data-url="{{route('route.destroy',$route)}}">
            <i class="fas fa-trash"></i>
        </x-deletebutton>
</div>
