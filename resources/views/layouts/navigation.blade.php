<nav class="pc-nav" x-data="{open:false}">
<div class="pc-wrap"><div class="pc-nav-inner">
<a class="pc-logo" href="{{ route('dashboard') }}">🐾 Pet<span>Care</span></a>
<div class="pc-links">
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'active':'' }}">Главная</a>
<a href="{{ route('pets.index') }}" class="{{ request()->routeIs('pets.*')?'active':'' }}">Мои питомцы</a>
<a href="{{ route('breeds.index') }}" class="{{ request()->routeIs('breeds.*')?'active':'' }}">Породы</a>
<a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*')?'active':'' }}">Статьи</a>
@auth<a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*')?'active':'' }}">Поддержка</a>
@if(auth()->user()->role === 'admin')<a href="{{ route('admin.dashboard') }}">Админка</a>@endif
<a href="{{ route('profile.edit') }}" class="pc-outline">{{ Auth::user()->name }}</a>
<form action="{{ route('logout') }}" method="POST">@csrf <button type="submit">Выйти</button></form>
@else<a href="{{ route('login') }}">Войти</a><a href="{{ route('register') }}" class="pc-button">Регистрация</a>@endauth
</div></div></div>
</nav>
