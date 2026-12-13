<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'О компании AsphaltX — переезды в Актау';
        $seoDescription = 'AsphaltX — команда переездов в Актау: квартирные и офисные перевозки, грузовое такси и межгород. Работаем 24/7, по договору, с фиксированной ценой.';
        $seoUrl = url('/o-kompanii/');
        $seoImage = asset('images/hero-movers.jpg');
        $phonePretty = '+7 (702) 110-57-42';
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <link rel="icon" href="{{ asset('favicon-asphaltx.svg') }}" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --navy:#0E4A78;
            --ink:#1C3348;
            --muted:#7A8794;
            --line:#D7E6F0;
            --orange:#FF9A1F;
        }
        html{scroll-behavior:smooth;overflow-x:hidden;}
        body{font-family:'Inter',sans-serif;color:var(--ink);background:#fff;}
        h1,h2,h3,h4{font-family:'Manrope',sans-serif;font-weight:800;letter-spacing:-.03em;}
        .container{max-width:1180px;}
        .site-header{position:sticky;top:0;z-index:1030;background:#fff;border-bottom:1px solid #E8EEF4;}
        .navbar-ax{padding:.6rem 0;background:#fff;}
        .brand-lockup{
            display:inline-flex;align-items:center;gap:.75rem;text-decoration:none;
            user-select:none;color:#0B1F3A;background:transparent;padding:0;border:0;
        }
        .brand-text{display:flex;flex-direction:column;line-height:1;}
        .brand-name{font-family:'Manrope',sans-serif;font-size:1.55rem;font-weight:800;font-style:italic;letter-spacing:-.04em;color:#0B1F3A;}
        .brand-name .ax{color:#FF6B00;}
        .brand-sub{margin-top:.25rem;font-size:11px;font-weight:500;letter-spacing:.04em;color:#64748B;}
        .navbar-ax .navbar-nav{gap:.18rem;}
        .navbar-ax .nav-link{
            color:#4A5C6C;font-weight:500;font-size:.88rem;padding:.4rem .58rem .5rem !important;position:relative;white-space:nowrap;
        }
        .navbar-ax .nav-link::before{
            content:'';position:absolute;left:.58rem;right:.72rem;bottom:0;height:2.5px;
            background:#FF6B00;border-radius:2px;transform:scaleX(0);transform-origin:center;
            transition:transform .2s ease;
        }
        .navbar-ax .nav-item:last-child .nav-link::before{right:.58rem;}
        .navbar-ax .nav-item:not(:last-child) .nav-link::after{
            content:'';position:absolute;right:-2px;top:50%;width:3px;height:3px;border-radius:50%;background:#C5D0DA;transform:translateY(-50%);
        }
        .navbar-ax .nav-link:hover{color:var(--navy);}
        .navbar-ax .nav-link:hover::before,
        .navbar-ax .nav-link.is-active::before{transform:scaleX(1);}
        .navbar-ax .nav-link.is-active{color:var(--navy);}
        .header-phone{color:var(--navy);font-weight:700;text-decoration:none;white-space:nowrap;font-size:.92rem;}
        .btn.btn-orange{
            background:#FF9A1F !important;border:1.5px solid #FF9A1F !important;color:#fff !important;
            font-weight:700;border-radius:10px;padding:.5rem 1.05rem;font-size:.88rem;
        }
        .btn.btn-orange:hover{background:#F08400 !important;border-color:#F08400 !important;color:#fff !important;}
        .page-hero{
            background:#fff;
            padding:2.6rem 0 1.4rem;
        }
        .page-hero h1{color:var(--navy);font-size:clamp(1.8rem,3.2vw,2.5rem);margin-bottom:.6rem;}
        .page-hero p{max-width:640px;color:#5B6B78;font-size:1.02rem;margin:0;}
        .about-card{
            background:#fff;border:1px solid var(--line);border-radius:16px;padding:1.25rem 1.2rem;height:100%;
        }
        .about-card .ic{font-size:1.45rem;color:#1565C0;margin-bottom:.55rem;}
        .about-card h3{font-size:1.05rem;color:var(--navy);margin-bottom:.4rem;}
        .about-card p{font-size:.9rem;color:#4A5C6C;margin:0;line-height:1.5;}
        .sec-title{color:var(--navy);font-size:1.55rem;margin:0 0 .85rem;}
        .lead-text{color:#4A5C6C;font-size:.98rem;line-height:1.6;max-width:720px;}
        footer{
            background:#0B1F3A;
            color:#C5D7EA;font-size:.88rem;border-top:0;
        }
        footer h6{color:#fff;font-weight:800;font-size:.92rem;}
        footer a{color:#C5D7EA;text-decoration:none;}
        footer a:hover{color:#fff;}
        footer .brand-lockup{color:#fff;}
        footer .brand-name{color:#fff;}
        footer .brand-name .ax{color:#FF6B00;}
        footer .brand-sub{color:#B7C7D8;}
        footer .border-top{border-color:rgba(255,255,255,.15) !important;}
    </style>
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-ax">
        <div class="container">
            @include('partials.logo', ['gid' => 'nav'])
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                @include('partials.nav', ['nav' => 'about'])
                <div class="d-flex align-items-center gap-3">
                    <a class="header-phone d-none d-lg-inline" href="tel:+77021105742"><i class="bi bi-telephone-fill me-1"></i>{{ $phonePretty }}</a>
                    <a href="{{ url('/#calc') }}" class="btn btn-orange">Рассчитать стоимость</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<section class="page-hero">
    <div class="container">
        <h1>О компании AsphaltX</h1>
        <p>Переезды и грузоперевозки в Актау и по Казахстану. Фиксируем цену, бережём вещи и закрываем задачу под ключ.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="sec-title">Кто мы</h2>
        <p class="lead-text mb-3">AsphaltX — местная команда грузчиков и водителей в Актау. Мы возим квартиры, частные дома и офисы, делаем грузовое такси и междугородние рейсы.</p>
        <p class="lead-text mb-3">Клиенту сразу понятна стоимость: квартирные тарифы фиксированные, офис и дом считаем по объёму, такси — от двух часов. Договор, акты и ЭСФ для юрлиц — по запросу.</p>
        <p class="lead-text mb-0">Работаем круглосуточно: можно заказать переезд в выходной или ночной слот, если нужно заехать без очередей в доме.</p>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <h2 class="sec-title">Как мы работаем</h2>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="about-card">
                    <div class="ic"><i class="bi bi-chat-dots"></i></div>
                    <h3>Заявка и расчёт</h3>
                    <p>Оставляете форму или звоните — называем цену и слот в тот же день.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="about-card">
                    <div class="ic"><i class="bi bi-box-seam"></i></div>
                    <h3>Упаковка и погрузка</h3>
                    <p>При необходимости привозим коробки и плёнку, разбираем мебель, поднимаем вещи.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="about-card">
                    <div class="ic"><i class="bi bi-truck"></i></div>
                    <h3>Перевозка</h3>
                    <p>Свой автопарк: от газели до фуры. Маршрут по городу или в другой регион.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="about-card">
                    <div class="ic"><i class="bi bi-house-check"></i></div>
                    <h3>Разгрузка под ключ</h3>
                    <p>Заносим, расставляем, собираем мебель. Для компаний — закрывающие документы.</p>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ url('/#calc') }}" class="btn btn-orange">Рассчитать стоимость</a>
        </div>
    </div>
</section>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.navbar-ax .nav-link').forEach(function(link){
        link.addEventListener('click', function(){
            var collapse = document.getElementById('mainNav');
            if (collapse && collapse.classList.contains('show') && window.bootstrap) {
                bootstrap.Collapse.getOrCreateInstance(collapse).hide();
            }
        });
    });
</script>
</body>
</html>
