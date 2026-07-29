<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administrar Reseñas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($reviews->count())
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Usuario</th>
                            <th class="text-left py-2">Servicio</th>
                            <th class="text-left py-2">Rating</th>
                            <th class="text-left py-2">Comentario</th>
                            <th class="text-left py-2">Fecha</th>
                            <th class="text-right py-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $review)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2">{{ $review->user->name }}</td>
                            <td class="py-2">
                                @if($review->reviewable)
                                    @php $r = $review->reviewable; @endphp
                                    @if($r instanceof \App\Models\Flight)
                                        Vuelo: {{ $r->origin }} → {{ $r->destination }}
                                    @elseif($r instanceof \App\Models\Hotel)
                                        Hotel: {{ $r->name }}
                                    @elseif($r instanceof \App\Models\Car)
                                        Auto: {{ $r->brand }} {{ $r->model }}
                                    @else
                                        {{ class_basename($r) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Eliminado</span>
                                @endif
                            </td>
                            <td class="py-2 text-yellow-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</td>
                            <td class="py-2 max-w-xs truncate">{{ $review->comment ?: '—' }}</td>
                            <td class="py-2 text-gray-500">{{ $review->created_at->format('d/m/Y') }}</td>
                            <td class="py-2 text-right">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" id="delete-review-{{ $review->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-review-{{ $review->id }}')" class="text-red-600 hover:underline text-xs">Eliminar</button>
                                </form>
                                <x-confirm-modal name="confirm-delete-review-{{ $review->id }}" message="Eliminar esta reseña?" formId="delete-review-{{ $review->id }}" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $reviews->links() }}</div>
                @else
                <p class="text-gray-500">No hay reseñas registradas.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
