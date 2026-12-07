<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ответ на тикет: ') . $ticket->subject }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 bg-gray-50 p-4 rounded">
                    <p><strong>Пользователь:</strong> {{ $ticket->user->name }}</p>
                    <p><strong>Вопрос:</strong> {{ $ticket->question }}</p>
                </div>

                <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Ответ *</label>
                        <textarea name="answer" rows="5" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $ticket->answer }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Статус</label>
                        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Открыт</option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>В обработке</option>
                            <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Закрыт</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Сохранить ответ</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>