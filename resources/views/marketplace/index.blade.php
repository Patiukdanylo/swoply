@auth
<x-layouts.app :title="'Marketplace'">
    @include('marketplace.partials.content')
</x-layouts.app>
@else
<x-layouts.marketplace :title="'Marketplace'">
    @include('marketplace.partials.content')
</x-layouts.marketplace>
@endauth
