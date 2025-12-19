@props(['property' => null])

<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    @php
        $img = $property->image ?? ($property['image'] ?? null) ?? asset('images/placeholder.png');
        $title = $property->title ?? ($property['title'] ?? 'Titre de la propriété');
        $address = $property->address ?? ($property['address'] ?? '—');
        $price = $property->price ?? ($property['price'] ?? '€—');
        $viewUrl = $property->view_url ?? ($property['view_url'] ?? '#');
        $actionUrl = $property->action_url ?? ($property['action_url'] ?? '#');
    @endphp

    <img src="{{ $img }}" alt="{{ $title }}" class="w-full h-48 object-cover">

    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
        <p class="text-sm text-gray-500 mt-1">{{ $address }}</p>

        <div class="mt-4 flex items-center justify-between">
            <div class="text-lg font-bold text-gray-900">{{ $price }}</div>

            <div class="flex items-center gap-2">
                <a href="{{ $viewUrl }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Voir</a>

                <x-primary-button :href="$actionUrl">Réserver</x-primary-button>
            </div>
        </div>
    </div>
</div>
