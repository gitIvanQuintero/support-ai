<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Nuevo Ticket</h2>
            <a href="{{ route('tickets.index') }}" class="text-indigo-600 hover:text-indigo-900">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <livewire:tickets.create-ticket />
            </div>
        </div>
    </div>
</x-app-layout>
