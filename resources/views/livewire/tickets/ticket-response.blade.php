<div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="font-semibold text-lg mb-4">Agregar Respuesta</h3>

        <div class="mb-4">
            <textarea wire:model="body" id="body-textarea" rows="4" placeholder="Escribe tu respuesta..."
                class="w-full border rounded-lg px-4 py-2 text-sm"></textarea>
            @error('body')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex gap-3">
            <button wire:click="saveResponse" wire:loading.attr="disabled"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 text-sm">
                Enviar Respuesta
            </button>

            <button wire:click="suggestWithAI" wire:loading.attr="disabled" wire:target="suggestWithAI"
                class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 text-sm">
                <span wire:loading wire:target="suggestWithAI">⏳ Generando...</span>
                <span wire:loading.remove wire:target="suggestWithAI">🤖 Sugerir con IA</span>
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('bodyUpdated', (event) => {
                document.getElementById('body-textarea').value = event.body;
            });
        });
    </script>
</div>
