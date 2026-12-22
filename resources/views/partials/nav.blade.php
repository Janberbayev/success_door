@php($nav = $nav ?? 'home')
<ul class="navbar-nav mx-auto my-2 my-lg-0">
    <li class="nav-item"><a class="nav-link {{ $nav === 'home' ? 'is-active' : '' }}" data-nav="home" href="{{ url('/') }}">Главная</a></li>
    <li class="nav-item"><a class="nav-link" data-nav="prices" href="{{ url('/#prices') }}">Услуги</a></li>
    <li class="nav-item"><a class="nav-link" data-nav="how" href="{{ url('/#how') }}">Как это работает</a></li>
    <li class="nav-item"><a class="nav-link {{ $nav === 'about' ? 'is-active' : '' }}" data-nav="about" href="{{ url('/o-kompanii/') }}">О компании</a></li>
    <li class="nav-item"><a class="nav-link" data-nav="faq" href="{{ url('/#faq') }}">FAQ</a></li>
    <li class="nav-item"><a class="nav-link" data-nav="footer" href="{{ url('/#footer') }}">Контакты</a></li>
</ul>
