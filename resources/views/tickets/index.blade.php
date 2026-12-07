
<x-app-layout>
    <x-slot name="header">
        <h2>Техническая поддержка</h2>
    </x-slot>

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

            @if (auth()->user()->role === 'user')
                <a href="{{ route('tickets.create') }}"
                   class="pc-button"
                   style="margin-top:18px">
                    + Задать вопрос
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="pc-card"
                 style="margin-bottom:16px;color:#176b4e">
                {{ session('success') }}
            </div>
        @endif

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
            {{ in_array(auth()->user()->role, ['admin', 'support'])
                ? 'Обращения пользователей'
                : 'Мои обращения' }}
        </h2>

        <div style="display:grid;gap:14px">

            @forelse ($tickets as $ticket)

                <article class="pc-card">

                    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center">

                        <h3 class="pc-title" style="font-size:20px">
                            {{ $ticket->subject }}
                        </h3>

                        <span class="pc-chip">
                            {{ [
                                'open' => 'Открыт',
                                'in_progress' => 'В работе',
                                'closed' => 'Решён'
                            ][$ticket->status] ?? $ticket->status }}
                        </span>

                    </div>

                    <p class="pc-muted" style="margin-top:11px">
                        {{ $ticket->question }}
                    </p>

                    @if ($ticket->answer)
                        <div class="pc-rule">
                            <strong>Ответ специалиста:</strong>

                            <p class="pc-muted">
                                {{ $ticket->answer }}
                            </p>
                        </div>
                    @endif

                    @if (in_array(auth()->user()->role, ['admin', 'support']))
                        <p style="margin-top:14px">
                            <a class="pc-outline"
                               href="{{ route('tickets.edit', $ticket) }}">
                                Ответить / изменить статус
                            </a>
                        </p>
                    @endif

                </article>

            @empty

                <div class="pc-empty">
                    Обращений пока нет. Вы можете задать первый вопрос.
                </div>

            @endforelse

        </div>

    </div>
</x-app-layout>
