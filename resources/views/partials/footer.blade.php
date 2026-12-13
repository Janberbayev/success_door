@php($phonePretty = $phonePretty ?? '+7 (702) 110-57-42')
<footer id="footer" class="pt-5 pb-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="mb-3">@include('partials.logo', ['gid' => 'ft'])</div>
                <p class="mb-0" style="max-width:280px;">Переезды и грузоперевозки по Актау и всему Казахстану. Быстро, аккуратно, под ключ.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Услуги и тарифы</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ url('/#prices') }}">Квартирные переезды</a></li>
                    <li><a href="{{ url('/#intercity') }}">Офисный переезд</a></li>
                    <li><a href="{{ url('/#intercity') }}">Частный дом</a></li>
                    <li><a href="{{ url('/#intercity') }}">Междугородние перевозки</a></li>
                    <li><a href="{{ url('/#taxi') }}">Грузовое такси</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Компания</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ url('/o-kompanii/') }}">О компании</a></li>
                    <li><a href="{{ url('/#reviews') }}">Отзывы клиентов</a></li>
                    <li><a href="{{ url('/#faq') }}">Вопросы и ответы (FAQ)</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Контакты и график</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="tel:+77021105742">{{ $phonePretty }}</a></li>
                    <li><a href="https://wa.me/77021105742" target="_blank" rel="noopener">WhatsApp · 24/7</a></li>
                    <li><a href="mailto:info@asphaltx.kz">info@asphaltx.kz</a></li>
                    <li>г. Актау, Мангистауская обл.</li>
                    <li>Круглосуточно, 24/7</li>
                </ul>
            </div>
        </div>
        <div class="pt-3 border-top" style="font-size:.8rem;">© {{ date('Y') }} AsphaltX. Все права защищены.</div>
    </div>
</footer>
