<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактировать: ') . $pet->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('pets.update', $pet) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Обязательно для обновления -->

                    <!-- Кличка -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Кличка *</label>
                        <input type="text" name="name" value="{{ old('name', $pet->name) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Вид и Порода -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Вид *</label>
                            <input type="text" name="species" value="{{ old('species', $pet->species) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Порода *</label>
                            <input type="text" name="breed" value="{{ old('breed', $pet->breed) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                    </div>

                    <!-- Дата рождения -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Дата рождения *</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $pet->birth_date->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <!-- Вес и Окрас -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Вес (кг)</label>
                            <input type="number" step="0.01" name="weight" value="{{ old('weight', $pet->weight) }}" class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Окрас</label>
                            <input type="text" name="color" value="{{ old('color', $pet->color) }}" class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <!-- Фото -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Фото питомца</label>
                        @if($pet->image)
                            <img src="{{ asset('storage/' . $pet->image) }}" class="h-20 mb-2 rounded">
                        @endif
                        <input type="file" name="image" accept="image/jpeg, image/png, image/webp" class="w-full border-gray-300 rounded-md shadow-sm">
                        <small class="text-gray-500">Оставьте пустым, чтобы не менять фото</small>
                    </div>

                    <!-- Стерилизация -->
                    <div class="mb-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_sterilized" value="1" {{ old('is_sterilized', $pet->is_sterilized) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span class="ml-2 text-gray-700">Стерилизован(а)</span>
                        </label>
                    </div>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Обновить данные
                    </button>
                    <a href="{{ route('pets.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Отмена</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>