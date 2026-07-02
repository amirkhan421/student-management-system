<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Notifications') }}</h2>
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800">Mark All as Read</button>
            </form>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            <div class="bg-white rounded-lg shadow">
                @forelse($notifications as $notification)
                <div class="p-4 border-b {{ $notification->is_read ? 'bg-white' : 'bg-blue-50' }}">
                    <div class="flex justify-between items-start">
                        <div class="flex gap-3">
                            <div class="mt-1">
                                @if($notification->type == 'attendance')
                                    <span class="text-2xl">⚠️</span>
                                @elseif($notification->type == 'fee')
                                    <span class="text-2xl">💰</span>
                                @elseif($notification->type == 'result')
                                    <span class="text-2xl">📝</span>
                                @else
                                    <span class="text-2xl">📢</span>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-semibold {{ $notification->is_read ? 'text-gray-700' : 'text-gray-900' }}">
                                    {{ $notification->title }}
                                </h4>
                                <p class="text-sm text-gray-600">{{ $notification->message }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if(!$notification->is_read)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-blue-600 hover:text-blue-800">✓ Read</button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    <p class="text-4xl mb-2">🔔</p>
                    <p>No notifications yet</p>
                </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>