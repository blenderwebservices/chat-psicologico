<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 h-[700px]">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg h-full flex flex-col">
                <!-- Chat Header -->
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-900 rounded-t-lg">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        AI Chat Interface
                    </h2>
                    <div>
                        <select id="model_id" class="rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($providers as $provider)
                                <optgroup label="{{ $provider->name }}">
                                    @foreach($provider->aiModels as $model)
                                        <option value="{{ $model->id }}">{{ $model->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Messages Area -->
                <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50 dark:bg-gray-900">
                    <div class="flex items-start">
                        <div class="bg-indigo-600 text-white p-3 rounded-lg max-w-lg shadow-sm">
                            ¡Hola! Selecciona un modelo y escribe un mensaje para comenzar la conversación.
                        </div>
                    </div>
                </div>

                <!-- Input Area -->
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 rounded-b-lg">
                    <form id="chat-form" class="flex space-x-4">
                        @csrf
                        <input type="text" id="user-message" placeholder="Escribe tu mensaje aquí..." autocomplete="off"
                            class="flex-1 rounded-lg shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 p-3">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors font-medium shadow-md">
                            Enviar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const chatBox = document.getElementById('chat-box');
        const userMessageInput = document.getElementById('user-message');
        const modelSelect = document.getElementById('model_id');

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = userMessageInput.value.trim();
            const modelId = modelSelect.value;
            if (!message) return;

            // Append user message
            appendMessage(message, 'user');
            userMessageInput.value = '';

            try {
                const response = await fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ message, model_id: modelId })
                });

                const data = await response.json();
                appendMessage(data.reply, 'ai');
            } catch (error) {
                console.error('Error:', error);
                appendMessage('Error al conectar con el servidor.', 'error');
            }
        });

        function appendMessage(text, type) {
            const div = document.createElement('div');
            div.className = `flex ${type === 'user' ? 'justify-end' : 'justify-start'}`;
            
            let colorClass = 'bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-200';
            if (type === 'user') colorClass = 'bg-indigo-600 text-white';
            if (type === 'error') colorClass = 'bg-red-500 text-white';

            div.innerHTML = `<div class="${colorClass} p-3 rounded-lg max-w-lg shadow-sm">${text}</div>`;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    </script>
</x-app-layout>
