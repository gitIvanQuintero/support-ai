<div>
    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700">Título</label>
            <input wire:model="title" type="text" class="mt-1 block w-full border rounded-lg px-4 py-2" />
            @error('title')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Categoría</label>
            <select wire:model="category_id" class="mt-1 block w-full border rounded-lg px-4 py-2">
                <option value="">Selecciona una categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Prioridad</label>
            <select wire:model="priority" class="mt-1 block w-full border rounded-lg px-4 py-2">
                <option value="low">Baja</option>
                <option value="medium">Media</option>
                <option value="high">Alta</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Descripción</label>
            <textarea wire:model="description" rows="4" class="mt-1 block w-full border rounded-lg px-4 py-2"></textarea>
            @error('description')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Crear Ticket
        </button>

    </form>
</div>
