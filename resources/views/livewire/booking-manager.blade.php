<div class="bg-white shadow rounded-lg p-4">
    <h2 class="text-lg font-semibold mb-3">Gestion des réservations</h2>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700">Property ID</label>
            <input wire:model.defer="property_id" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="ID de la propriété">
            @error('property_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Date</label>
            <input wire:model.defer="date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('date') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="text-right">
            <button wire:click="createBooking" type="button" class="inline-block">
                <x-primary-button>Créer</x-primary-button>
            </button>
        </div>
    </div>

    <div class="mt-6">
        <h3 class="text-sm font-medium text-gray-700">Réservations récentes</h3>
        <ul class="mt-2 divide-y divide-gray-100">
            @forelse($bookings as $b)
                <li class="py-3 flex justify-between items-center">
                    <div>
                        <div class="text-sm font-medium text-gray-900">Propriété: {{ $b->property_id }} — {{ $b->date ?? $b->created_at }}</div>
                        <div class="text-xs text-gray-500">Par: {{ $b->user_id ?? 'Invité' }}</div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button wire:click="cancelBooking({{ $b->id }})" class="text-sm text-red-600 hover:underline">Annuler</button>
                    </div>
                </li>
            @empty
                <li class="py-3 text-sm text-gray-500">Aucune réservation trouvée.</li>
            @endforelse
        </ul>
    </div>
</div>
