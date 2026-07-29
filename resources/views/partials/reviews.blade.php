<div class="px-6 pb-6">
    <hr class="mb-6">

    <h3 class="text-xl font-bold mb-6">Reseñas</h3>

    @php $avgRating = $service->reviews->avg('rating'); @endphp
    @if($service->reviews->count())
    <div class="flex items-center gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
        <div class="text-center">
            <span class="text-3xl font-bold text-indigo-600">{{ number_format($avgRating, 1) }}</span>
            <p class="text-sm text-gray-500">{{ $service->reviews->count() }} reseña(s)</p>
        </div>
        <div class="text-yellow-400 text-lg">
            @for($i = 1; $i <= 5; $i++)
                @if($i <= round($avgRating))&#9733;@else&#9734;@endif
            @endfor
        </div>
    </div>

    <div class="space-y-4 mb-8">
        @foreach($service->reviews->sortByDesc('created_at') as $review)
        <div class="border rounded-lg p-4">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="font-semibold">{{ $review->user->name }}</p>
                    <div class="text-yellow-400 text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)&#9733;@else&#9734;@endif
                        @endfor
                    </div>
                </div>
                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
            </div>
            @if($review->comment)
            <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-500 mb-6">Aún no hay reseñas para este servicio.</p>
    @endif

    @auth
    @if(Auth::user()->isAdmin())
    <p class="text-gray-500 text-sm">Los administradores no pueden dejar reseñas.</p>
    @elseif(!$userReview)
    <div class="bg-gray-50 rounded-lg p-6">
        <h4 class="font-semibold text-lg mb-4">Deja tu reseña</h4>
        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf
            <input type="hidden" name="reviewable_type" value="{{ get_class($service) }}">
            <input type="hidden" name="reviewable_id" value="{{ $service->id }}">

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Calificación</label>
                <div class="flex gap-1 text-3xl" x-data="{ rating: 0 }">
                    <template x-for="star in [1,2,3,4,5]" :key="star">
                        <button type="button" @click="rating = star"
                            class="transition-colors"
                            :class="star <= rating ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-300'"
                            x-text="star <= rating ? '\u2605' : '\u2606'">
                        </button>
                    </template>
                    <input type="hidden" name="rating" x-model="rating">
                </div>
                @error('rating')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label for="comment" class="block text-sm font-medium mb-2">Comentario (opcional)</label>
                <textarea name="comment" id="comment" rows="3" class="w-full border rounded-md px-3 py-2 text-sm" maxlength="1000" placeholder="Comparte tu experiencia..."></textarea>
                @error('comment')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                Enviar Reseña
            </button>
        </form>
    </div>
    @else
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-green-700 text-sm">
        Ya has reseñado este servicio. 
    </div>
    @endif
    @else
    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline text-sm">Inicia sesión para dejar una reseña</a>
    @endauth
</div>
