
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
        <h2>Техническая поддержка</h2>
     <?php $__env->endSlot(); ?>

    <div class="pc-content">

        <div class="pc-card" style="background:#eef8f2;margin-bottom:22px">
            <span class="pc-tag">Помощь пользователям</span>

            <h2 class="pc-title" style="margin-top:11px">
                Мы поможем разобраться с PetCare
            </h2>

            <p class="pc-muted" style="margin-top:11px">
                Если не получается добавить питомца, изменить профиль
                или найти нужную функцию — отправьте обращение.
                Вопросы о здоровье животного необходимо адресовать ветеринару.
            </p>

            <?php if(auth()->user()->role === 'user'): ?>
                <a href="<?php echo e(route('tickets.create')); ?>"
                   class="pc-button"
                   style="margin-top:18px">
                    + Задать вопрос
                </a>
            <?php endif; ?>
        </div>

        <?php if(session('success')): ?>
            <div class="pc-card"
                 style="margin-bottom:16px;color:#176b4e">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="pc-grid-two" style="margin-bottom:26px">

            <div class="pc-card">
                <h3 class="pc-title" style="font-size:21px">
                    Как добавить питомца?
                </h3>

                <p class="pc-muted" style="margin-top:10px">
                    Откройте «Мои питомцы» → «Добавить питомца»,
                    заполните карточку и нажмите «Сохранить».
                </p>
            </div>

            <div class="pc-card">
                <h3 class="pc-title" style="font-size:21px">
                    Где посмотреть прививки?
                </h3>

                <p class="pc-muted" style="margin-top:10px">
                    Откройте карточку питомца и перейдите к дневнику
                    здоровья. Новую запись можно внести там же.
                </p>
            </div>

        </div>

        <h2 class="pc-title" style="margin-bottom:20px">
            <?php echo e(in_array(auth()->user()->role, ['admin', 'support'])
                ? 'Обращения пользователей'
                : 'Мои обращения'); ?>

        </h2>

        <div style="display:grid;gap:14px">

            <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <article class="pc-card">

                    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center">

                        <h3 class="pc-title" style="font-size:20px">
                            <?php echo e($ticket->subject); ?>

                        </h3>

                        <span class="pc-chip">
                            <?php echo e([
                                'open' => 'Открыт',
                                'in_progress' => 'В работе',
                                'closed' => 'Решён'
                            ][$ticket->status] ?? $ticket->status); ?>

                        </span>

                    </div>

                    <p class="pc-muted" style="margin-top:11px">
                        <?php echo e($ticket->question); ?>

                    </p>

                    <?php if($ticket->answer): ?>
                        <div class="pc-rule">
                            <strong>Ответ специалиста:</strong>

                            <p class="pc-muted">
                                <?php echo e($ticket->answer); ?>

                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if(in_array(auth()->user()->role, ['admin', 'support'])): ?>
                        <p style="margin-top:14px">
                            <a class="pc-outline"
                               href="<?php echo e(route('tickets.edit', $ticket)); ?>">
                                Ответить / изменить статус
                            </a>
                        </p>
                    <?php endif; ?>

                </article>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="pc-empty">
                    Обращений пока нет. Вы можете задать первый вопрос.
                </div>

            <?php endif; ?>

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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\PetCare\resources\views/tickets/index.blade.php ENDPATH**/ ?>