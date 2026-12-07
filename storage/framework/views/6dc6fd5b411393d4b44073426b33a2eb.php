<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e($pet->name); ?> — Здоровье и Уход
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- БЛОК 1: ДНЕВНИК ЗДОРОВЬЯ -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">Дневник здоровья</h3>
                    
                    <!-- Форма добавления -->
                    <form action="<?php echo e(route('health.store', $pet)); ?>" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                        <?php echo csrf_field(); ?>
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
                        <?php $__empty_1 = true; $__currentLoopData = $pet->healthRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="border-l-4 border-blue-500 pl-4 py-1 bg-blue-50">
                                <div class="font-bold text-gray-800"><?php echo e($record->record_date->format('d.m.Y')); ?> — <?php echo e($record->record_type); ?></div>
                                <div class="text-gray-600 text-sm"><?php echo e($record->description); ?></div>
                                <form action="<?php echo e(route('health.destroy',[$pet,$record])); ?>" method="POST" onsubmit="return confirm('Удалить запись?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="text-red-600 text-xs mt-1">Удалить запись</button></form>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-gray-500 text-sm italic">Записей пока нет.</p>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- БЛОК 2: ГРАФИК УХОДА -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">График ухода</h3>
                    
                    <!-- Форма добавления -->
                    <form action="<?php echo e(route('schedule.store', $pet)); ?>" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                        <?php echo csrf_field(); ?>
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
                        <?php $__empty_1 = true; $__currentLoopData = $pet->careSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="border-l-4 border-green-500 pl-4 py-1 bg-green-50 flex justify-between items-center">
                                <div>
                                    <div class="font-bold text-gray-800"><?php echo e($schedule->task_time); ?> — <?php echo e($schedule->task_type); ?></div>
                                    <div class="text-gray-600 text-sm"><?php echo e($schedule->frequency); ?></div>
                                </div>
                                <div class="flex flex-col gap-1 items-end">
                                    <form method="POST" action="<?php echo e(route('schedule.toggle',[$pet,$schedule])); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="px-2 py-1 rounded text-xs <?php echo e($schedule->is_completed ? 'bg-green-200' : 'bg-amber-100'); ?>"><?php echo e($schedule->is_completed ? '✓ Выполнено' : 'Отметить выполненным'); ?></button></form>
                                    <form method="POST" action="<?php echo e(route('schedule.destroy',[$pet,$schedule])); ?>" onsubmit="return confirm('Удалить задачу?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="text-red-600 text-xs">Удалить</button></form>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-gray-500 text-sm italic">Задач пока нет.</p>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
            
            <div class="mt-6">
                <a href="<?php echo e(route('pets.index')); ?>" class="text-blue-600 hover:text-blue-800 font-bold">← Назад к списку питомцев</a>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\PetCare\resources\views/pets/show.blade.php ENDPATH**/ ?>