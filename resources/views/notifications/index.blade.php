<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notificaciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($notifications->count() > 0)
                        <div class="space-y-3">
                            @foreach($notifications as $notification)
                                <div class="flex items-start justify-between p-4 rounded-lg border {{ $notification->is_read ? 'bg-white border-gray-200' : 'bg-indigo-50 border-indigo-200' }}">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            @if(!$notification->is_read)
                                                <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                            @endif
                                            <span class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-1 {{ $notification->is_read ? 'text-gray-600' : 'text-gray-900 font-medium' }}">{{ $notification->message }}</p>
                                    </div>
                                    @if(!$notification->is_read)
                                        <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="text-sm text-indigo-600 hover:text-indigo-900">Marcar leída</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No tienes notificaciones.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
