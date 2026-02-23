<div>
    {{-- Filtros --}}
    <div class="mb-6 flex flex-col md:flex-row gap-4">
        <input wire:model.live="search" type="text" placeholder="Buscar ticket..."
            class="border rounded-lg px-4 py-2 w-full md:w-1/3" />

        <select wire:model.live="filterStatus" class="border rounded-lg px-4 py-2">
            <option value="">Todos los estados</option>
            <option value="open">Abierto</option>
            <option value="in_progress">En progreso</option>
            <option value="closed">Cerrado</option>
        </select>

        <select wire:model.live="filterPriority" class="border rounded-lg px-4 py-2">
            <option value="">Todas las prioridades</option>
            <option value="low">Baja</option>
            <option value="medium">Media</option>
            <option value="high">Alta</option>
        </select>
    </div>

    {{-- Tabla --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prioridad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $ticket->id }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ticket->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <span class="px-2 py-1 rounded-full text-white text-xs"
                                style="background-color: {{ $ticket->category->color }}">
                                {{ $ticket->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @php
                                $statusColors = [
                                    'open' => 'bg-green-100 text-green-800',
                                    'in_progress' => 'bg-yellow-100 text-yellow-800',
                                    'closed' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$ticket->status] }}">
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @php
                                $priorityColors = [
                                    'low' => 'bg-blue-100 text-blue-800',
                                    'medium' => 'bg-yellow-100 text-yellow-800',
                                    'high' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $priorityColors[$ticket->priority] }}">
                                {{ $ticket->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $ticket->user->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('tickets.show', $ticket) }}"
                                class="text-indigo-600 hover:text-indigo-900">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No hay tickets.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
</div>
