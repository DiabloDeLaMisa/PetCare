<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $pet->name }} — Здоровье и Уход
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- БЛОК 1: ДНЕВНИК ЗДОРОВЬЯ -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">Дневник здоровья</h3>
                    
                    <!-- Форма добавления -->
                    <form action="{{ route('health.store', $pet) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                        @csrf
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Дата</label>
                            <input type="date" name="record_date" required class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Тип записи</label>
                            <select name="record_type" class="w-full border-gray-300 rounded text-sm">
                                <option value="Вакцинация">Вакцинация</option>
                                <option value="Визит к врачу">Визит к врачу</option>
                                <option value="Прием лекарств">Прием лекарств</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Описание</label>
                            <textarea name="description" placeholder="Что произошло?" required class="w-full border-gray-300 rounded text-sm" rows="2"></textarea>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Добавить запись</button>
                    </form>

                    <!-- Список записей -->
                    <ul class="space-y-4">
                        @forelse($pet->healthRecords as $record)
                            <li class="border-l-4 border-blue-500 pl-4 py-1 bg-blue-50">
                                <div class="font-bold text-gray-800">{{ $record->record_date->format('d.m.Y') }} — {{ $record->record_type }}</div>
                                <div class="text-gray-600 text-sm">{{ $record->description }}</div>
                                <form action="{{ route('health.destroy',[$pet,$record]) }}" method="POST" onsubmit="return confirm('Удалить запись?')">@csrf @method('DELETE')<button class="text-red-600 text-xs mt-1">Удалить запись</button></form>
                            </li>
                        @empty
                            <p class="text-gray-500 text-sm italic">Записей пока нет.</p>
                        @endforelse
                    </ul>
                </div>

                <!-- БЛОК 2: ГРАФИК УХОДА -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">График ухода</h3>
                    
                    <!-- Форма добавления -->
                    <form action="{{ route('schedule.store', $pet) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                        @csrf
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Задача</label>
                            <select name="task_type" class="w-full border-gray-300 rounded text-sm">
                                <option value="Кормление">Кормление</option>
                                <option value="Прогулка">Прогулка</option>
                                <option value="Гигиена">Гигиена</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Время</label>
                            <input type="time" name="task_time" required class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700">Периодичность</label>
                            <input type="text" name="frequency" placeholder="Например: Ежедневно" required class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">Добавить задачу</button>
                    </form>

                    <!-- Список задач -->
                    <ul class="space-y-4">
                        @forelse($pet->careSchedules as $schedule)
                            <li class="border-l-4 border-green-500 pl-4 py-1 bg-green-50 flex justify-between items-center">
                                <div>
                                    <div class="font-bold text-gray-800">{{ $schedule->task_time }} — {{ $schedule->task_type }}</div>
                                    <div class="text-gray-600 text-sm">{{ $schedule->frequency }}</div>
                                </div>
                                <div class="flex flex-col gap-1 items-end">
                                    <form method="POST" action="{{ route('schedule.toggle',[$pet,$schedule]) }}">@csrf @method('PATCH')<button class="px-2 py-1 rounded text-xs {{ $schedule->is_completed ? 'bg-green-200' : 'bg-amber-100' }}">{{ $schedule->is_completed ? '✓ Выполнено' : 'Отметить выполненным' }}</button></form>
                                    <form method="POST" action="{{ route('schedule.destroy',[$pet,$schedule]) }}" onsubmit="return confirm('Удалить задачу?')">@csrf @method('DELETE')<button class="text-red-600 text-xs">Удалить</button></form>
                                </div>
                            </li>
                        @empty
                            <p class="text-gray-500 text-sm italic">Задач пока нет.</p>
                        @endforelse
                    </ul>
                </div>

            </div>
            
            <div class="mt-6">
                <a href="{{ route('pets.index') }}" class="text-blue-600 hover:text-blue-800 font-bold">← Назад к списку питомцев</a>
            </div>
        </div>
    </div>
</x-app-layout>