<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Задать вопрос в техподдержку') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('tickets.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Тема *</label>
                        <input type="text" name="subject" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Вопрос *</label>
                        <textarea name="question" rows="5" class="w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                    </div>
                    <button type="submit" class="pc-button">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>