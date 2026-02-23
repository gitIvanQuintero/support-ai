<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Ticket #{{ $ticket->id }}: {{ $ticket->title }}</h2>
            <a href="{{ route('tickets.index') }}" class="text-indigo-600 hover:text-indigo-900">← Volver</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Detalle del ticket --}}
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex gap-4 mb-4">
                    <span class="px-2 py-1 rounded-full text-white text-xs"
                        style="background-color: {{ $ticket->category->color }}">
                        {{ $ticket->category->name }}
                    </span>
                    <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                        {{ $ticket->priority }}
                    </span>
                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                        {{ $ticket->status }}
                    </span>
                </div>
                <p class="text-gray-700">{{ $ticket->description }}</p>
                <p class="text-sm text-gray-400 mt-4">Creado por {{ $ticket->user->name }} —
                    {{ $ticket->created_at->diffForHumans() }}</p>
            </div>

            {{-- Respuestas --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Respuestas</h3>

                @forelse($ticket->responses as $response)
                    <div
                        class="mb-4 p-4 rounded-lg {{ $response->is_ai_generated ? 'bg-purple-50 border border-purple-200' : 'bg-gray-50' }}">
                        <div class="flex justify-between mb-2">
                            <span class="font-medium text-sm">
                                {{ $response->user->name }}
                                @if ($response->is_ai_generated)
                                    <span class="ml-2 text-xs text-purple-600">🤖 IA</span>
                                @endif
                            </span>
                            <span class="text-xs text-gray-400">{{ $response->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 text-sm">{{ $response->body }}</p>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">No hay respuestas aún.</p>
                @endforelse
            </div>

            {{-- Componente Livewire para responder --}}
            <livewire:tickets.ticket-response :ticket="$ticket" />

        </div>
    </div>
</x-app-layout>
