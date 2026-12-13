@php($nav = $nav ?? 'home')
<ul class="navbar-nav mx-auto my-2 my-lg-0">
    <li class="nav-item"><a class="nav-link {{ $nav === 'home' ? 'is-active' : '' }}" href="{{ url('/') }}">Главная</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/#prices') }}">Услуги</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/#how') }}">Как это работает</a></li>
    <li class="nav-item"><a class="nav-link {{ $nav === 'about' ? 'is-active' : '' }}" href="{{ url('/o-kompanii/') }}">О компании</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/#faq') }}">FAQ</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/#footer') }}">Контакты</a></li>
</ul>
