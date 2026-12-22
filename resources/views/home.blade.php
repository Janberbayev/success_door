<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Переезд в Актау — AsphaltX | Logistics & Moving';
        $seoDescription = 'Быстрые и надёжные переезды с AsphaltX: квартирные, офисные, грузовое такси и междугородние перевозки по Актау и Казахстану.';
        $seoKeywords = 'переезд Актау, AsphaltX, квартирный переезд Актау, грузоперевозки Актау, грузчики Актау';
        $seoUrl = url('/');
        $seoImage = asset('images/hero-movers.jpg');
        $seoPhone = '+77021105742';
        $seoEmail = 'info@asphaltx.kz';
        $phonePretty = '+7 (702) 110-57-42';
        $extraOptions = [
            'Коробки' => 8000,
            'Стретч-плёнка' => 5000,
            'Упаковка вещей' => 25000,
            'Разборка / сборка мебели' => 30000,
            'Подъём на этаж' => 10000,
            'Вывоз мусора' => 15000,
        ];
        $extraLabels = [
            'Коробки' => 'Коробки для упаковки',
            'Стретч-плёнка' => 'Стретч-плёнка',
            'Упаковка вещей' => 'Упаковка вещей',
            'Разборка / сборка мебели' => 'Разборка / сборка мебели',
            'Подъём на этаж' => 'Подъём на этаж',
            'Вывоз мусора' => 'Вывоз мусора',
        ];
        $oldExtras = old('extra_services', []);
        $waPhone = '77021105742';
        $waHref = function (string $text) use ($waPhone) {
            return 'https://wa.me/'.$waPhone.'?text='.rawurlencode($text);
        };
        $waApt1 = $waHref('Здравствуйте, AsphaltX! Хочу заказать тариф: 1-комнатная квартира (40 000 ₸). Дата переезда: ___, адрес откуда/куда: ___');
        $waApt2 = $waHref('Здравствуйте, AsphaltX! Хочу заказать тариф: 2-комнатная квартира (75 000 ₸). Дата переезда: ___, адрес откуда/куда: ___');
        $waApt3 = $waHref('Здравствуйте, AsphaltX! Хочу заказать тариф: 3-комнатная квартира (110 000 ₸). Дата переезда: ___, адрес откуда/куда: ___');
        $waHouse = $waHref('Здравствуйте, AsphaltX! Хочу заказать тариф: частный дом / коттедж (от 180 000 ₸). Дата переезда: ___, адрес откуда/куда: ___');
        $waOffice = $waHref('Здравствуйте! Интересует офисный переезд (от 150 000 ₸) с договором и документами. Количество рабочих мест: ___');
        $waIntercity = $waHref('Здравствуйте! Нужен расчёт междугороднего переезда. Маршрут: Актау — ___, примерный объём вещей: ___');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="author" content="AsphaltX">
    <meta name="geo.region" content="KZ-MAN">
    <meta name="geo.placename" content="Актау">
    <meta name="language" content="Russian">
    <link rel="canonical" href="{{ $seoUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:site_name" content="AsphaltX">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="Переезд в Актау — AsphaltX">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <link rel="icon" href="{{ asset('favicon-asphaltx.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon-asphaltx.svg') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('favicon-asphaltx.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'MovingCompany',
        'name' => 'AsphaltX',
        'alternateName' => 'AX',
        'url' => $seoUrl,
        'logo' => asset('favicon-asphaltx.svg'),
        'image' => $seoImage,
        'description' => $seoDescription,
        'telephone' => $seoPhone,
        'email' => $seoEmail,
        'priceRange' => '₸₸',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Актау',
            'addressRegion' => 'Мангистауская область',
            'addressCountry' => 'KZ',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 43.6481,
            'longitude' => 51.1722,
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Актау'],
            ['@type' => 'AdministrativeArea', 'name' => 'Мангистауская область'],
            ['@type' => 'Country', 'name' => 'Казахстан'],
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
            'opens' => '08:00',
            'closes' => '22:00',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Услуги переезда в Актау',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Квартирный переезд в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Офисный переезд в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Грузовое такси в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Межгородский переезд из Актау']],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <style>
        :root{
            --navy:#0E4A78;
            --navy-deep:#0A3A62;
            --ink:#1C3348;
            --muted:#7A8794;
            --line:#D7E6F0;
            --orange:#FF9A1F;
            --orange-dark:#F08400;
            --green:#1DB954;
            --blue:#2B7DE9;
            --soft:#F4FAFF;
        }
        html{scroll-behavior:smooth;overflow-x:hidden;}
        body{font-family:'Inter',sans-serif;color:var(--ink);background:#fff;}
        h1,h2,h3,h4{font-family:'Manrope',sans-serif;font-weight:800;letter-spacing:-.03em;}
        section{scroll-margin-top:84px;}
        .container{max-width:1180px;}

        .site-header{position:sticky;top:0;z-index:1030;background:#fff;border-bottom:1px solid #E8EEF4;box-shadow:none;}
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
            content:'';position:absolute;left:.58rem;right:.58rem;bottom:0;height:2.5px;
            background:#FF6B00;border-radius:2px;transform:scaleX(0);transform-origin:center;
            transition:transform .2s ease;pointer-events:none;
        }
        .navbar-ax .nav-item:not(:last-child) .nav-link::after{
            content:'';position:absolute;right:-2px;top:50%;width:3px;height:3px;border-radius:50%;background:#C5D0DA;transform:translateY(-50%);
        }
        .navbar-ax .nav-link:hover{color:var(--navy);}
        .navbar-ax .nav-link.is-active{color:var(--navy);}
        .navbar-ax .nav-link.is-active::before{transform:scaleX(1);}
        .header-phone{color:var(--navy);font-weight:700;text-decoration:none;white-space:nowrap;font-size:.92rem;}
        .btn.btn-orange{
            background:#FF9A1F !important;border:1.5px solid #FF9A1F !important;color:#fff !important;
            font-weight:700;border-radius:10px;padding:.5rem 1.05rem;font-size:.88rem;
        }
        .btn.btn-orange:hover{background:#F08400 !important;border-color:#F08400 !important;color:#fff !important;}
        .btn.btn-navy,.btn.btn-blue{
            background:#1565C0 !important;border:1.5px solid #1565C0 !important;color:#fff !important;
            font-weight:700;border-radius:10px;padding:.5rem 1.05rem;
        }
        .btn.btn-navy:hover,.btn.btn-blue:hover{background:#0E4A78 !important;border-color:#0E4A78 !important;color:#fff !important;}

        .hero{
            position:relative;overflow:hidden;min-height:500px;
            background:#E7F4FC;
        }
        .hero-visual{
            position:absolute;right:0;top:0;bottom:0;width:66%;
        }
        .hero-visual img{
            width:100%;height:100%;
            object-fit:cover;object-position:58% 14%;
            -webkit-mask-image:linear-gradient(90deg,transparent 0%,rgba(0,0,0,.45) 10%,#000 22%);
            mask-image:linear-gradient(90deg,transparent 0%,rgba(0,0,0,.45) 10%,#000 22%);
        }
        .hero-visual::before{
            content:'';position:absolute;inset:0;z-index:1;pointer-events:none;
            background:linear-gradient(90deg,#E7F4FC 0%,rgba(231,244,252,.4) 8%,rgba(231,244,252,0) 22%);
        }
        .hero-inner{position:relative;z-index:2;padding:3.2rem 0 2.8rem;max-width:540px;}
        .hero-copy{max-width:100%;}
        .hero-chip{
            display:inline-flex;align-items:center;gap:.35rem;background:#fff;border:1px solid #E6EEF4;
            border-radius:999px;padding:.28rem .85rem;font-size:.8rem;font-weight:600;color:var(--navy);margin-bottom:1rem;
            box-shadow:0 8px 18px -10px rgba(18,58,92,.35);
        }
        .hero-chip i{color:#22C55E;font-size:.9rem;}
        .hero h1{font-size:clamp(1.9rem,3.8vw,2.85rem);color:#0E4A78;line-height:1.12;margin-bottom:.7rem;}
        .hero h1 .ax{color:#FF6B00;}
        .hero-lead{max-width:430px;color:#5B6B78;font-size:1.02rem;line-height:1.45;}
        .hero-feats{display:flex;align-items:stretch;margin-top:1.45rem;width:100%;max-width:400px;}
        .hero-feat{
            flex:1;min-width:0;text-align:center;padding:0 .4rem;
            border-right:1px solid rgba(14,74,120,.22);
        }
        .hero-feat:first-child{padding-left:0;}
        .hero-feat:last-child{border-right:0;padding-right:0;}
        .hero-feat .ic{
            display:flex;align-items:center;justify-content:center;
            color:#0E4A78;font-size:1.55rem;line-height:1;margin-bottom:.45rem;
            background:none;border:0;width:auto;height:auto;box-shadow:none;
        }
        .hero-feat span{display:block;font-size:.72rem;font-weight:600;color:#0E4A78;line-height:1.25;}

        .badge-row{margin-bottom:.45rem;}
        .pill{display:inline-flex;align-items:center;gap:.4rem;border-radius:999px;padding:.28rem .8rem;font-size:.76rem;font-weight:700;color:#fff;}
        .pill .dot{width:7px;height:7px;border-radius:50%;background:#fff;}
        .pill.green{background:#16A34A;color:#fff;}
        .pill.blue{background:#1565C0;color:#fff;}
        .pill.orange{background:#FF9A1F;color:#fff;}
        .sec-title{color:var(--navy);font-size:1.55rem;margin:0;}
        .sec-sub{color:var(--muted);font-size:.86rem;margin:.15rem 0 0;}
        .how-card{
            background:#fff;border:1px solid var(--line);border-radius:16px;padding:1.2rem 1.1rem;height:100%;
        }
        .how-num{
            width:32px;height:32px;border-radius:50%;background:#E7F4FC;color:var(--navy);
            font-family:'Manrope',sans-serif;font-weight:800;font-size:.9rem;
            display:flex;align-items:center;justify-content:center;margin-bottom:.65rem;
        }
        .how-card h3{font-size:1.02rem;color:var(--navy);margin-bottom:.35rem;}
        .how-card p{font-size:.86rem;color:#4A5C6C;margin:0;line-height:1.45;}

        .tariff-card{
            background:#fff;border-radius:16px;padding:.7rem;
            height:100%;display:flex;gap:.75rem;align-items:center;
            box-shadow:0 10px 24px -16px rgba(18,58,92,.35);
        }
        .tariff-photo{width:96px;min-width:96px;height:86px;border-radius:12px;overflow:hidden;background:#EEF3F7;}
        .tariff-photo img{width:100%;height:100%;object-fit:cover;}
        .tariff-name{font-weight:700;font-size:.86rem;color:var(--navy);margin-bottom:.1rem;}
        .tariff-price{font-family:'Manrope',sans-serif;font-weight:800;font-size:1.28rem;color:var(--navy);line-height:1.15;}
        .block-green .tariff-price,
        .block-blue .tariff-price{color:#16A34A;}
        .tariff-meta{font-size:.72rem;color:var(--muted);margin:.18rem 0 .45rem;}
        .block-green{background:#F0FBF4;border:1px solid #CDEDD8;border-radius:24px;padding:1.15rem 1.15rem 1.05rem;}
        .block-blue{background:#F0F6FD;border:1px solid #D0E4F8;border-radius:24px;padding:1.15rem 1.15rem 1.05rem;}
        .block-orange{background:#FFF8EE;border:1px solid #F5E3C0;border-radius:24px;padding:1rem 1.15rem;}
        .taxi-row{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
        .taxi-art{width:340px;height:160px;background:#FFF8EE;flex-shrink:0;}
        .taxi-art img{width:100%;height:100%;object-fit:contain;object-position:center;}
        .clock-badge{
            width:52px;height:52px;border-radius:50%;background:#fff;border:2px solid var(--orange);
            display:flex;align-items:center;justify-content:center;color:var(--orange);font-size:1.45rem;flex-shrink:0;
        }

        .order-wrap{border-radius:22px;overflow:hidden;box-shadow:0 18px 40px -24px rgba(14,58,95,.45);}
        .order-head{background:linear-gradient(90deg,#0E4A78 0%, #1768A8 100%);color:#fff;padding:1.15rem 1.4rem;}
        .order-head h2{font-size:1.45rem;margin:0;}
        .order-head p{margin:.2rem 0 0;opacity:.85;font-size:.88rem;}
        .order-body{background:#fff;border:1px solid var(--line);border-top:0;padding:1.35rem 1.4rem 1.5rem;}
        .form-label{font-size:.78rem;font-weight:700;color:var(--navy);margin-bottom:.3rem;}
        .form-control,.form-select{
            border-radius:10px;border-color:#D5DEE7;font-size:.9rem;padding:.55rem .75rem;
        }
        .form-control:focus,.form-select:focus{
            border-color:var(--blue);box-shadow:0 0 0 .2rem rgba(47,125,225,.12);
        }
        .lift-check{font-size:.82rem;font-weight:600;color:var(--ink);margin-top:.45rem;}
        .extra-grid{display:grid;grid-template-columns:1fr 1fr;gap:.35rem .8rem;}
        @media (max-width:575.98px){.extra-grid{grid-template-columns:1fr;}}
        .form-check-label{font-size:.86rem;}
        .form-check-input:checked{background-color:var(--orange);border-color:var(--orange);}
        .calc-result-box{display:none;background:var(--soft);border:1px solid var(--line);border-radius:12px;padding:1rem;}
        .calc-result-box.is-visible{display:block;}
        .order-step{display:none !important;}
        .order-step.is-visible{display:block !important;}
        #orderSubmitWrap.is-visible{display:flex !important;}
        .calc-result-price{font-family:'Manrope',sans-serif;font-weight:800;font-size:1.5rem;color:var(--navy);}

        .review-card{
            background:#fff;border:1px solid var(--line);border-radius:16px;padding:1.15rem 1.1rem;height:100%;
        }
        .stars{color:#FFB400;font-size:.85rem;margin-bottom:.55rem;}
        .review-card p{font-size:.88rem;color:#3E4C59;line-height:1.5;margin-bottom:.8rem;}
        .review-name{font-weight:700;font-size:.86rem;color:var(--navy);}

        .faq-list .accordion-item{border:0;border-bottom:1px solid var(--line);background:transparent;}
        .faq-list .accordion-button{
            font-weight:600;font-size:.95rem;color:var(--navy);background:transparent;padding:.95rem 0;box-shadow:none !important;
        }
        .faq-list .accordion-button:not(.collapsed){color:var(--navy);}
        .faq-list .accordion-button::after{
            background-image:none;content:'+';font-size:1.35rem;font-weight:400;color:#9AA8B5;
            width:auto;height:auto;transform:none;
        }
        .faq-list .accordion-button:not(.collapsed)::after{content:'−';transform:none;}
        .faq-list .accordion-body{padding:0 0 1rem;font-size:.9rem;color:var(--muted);}
        @media (max-width:991.98px){
            .hero{min-height:0;background:linear-gradient(180deg,#E7F4FC 0%,#F7FBFE 100%);}
            .hero-visual{position:relative;width:100%;height:280px;}
            .hero-visual img{
                object-fit:cover;object-position:center 42%;
                -webkit-mask-image:linear-gradient(180deg,#000 0%,#000 72%,transparent 100%);
                mask-image:linear-gradient(180deg,#000 0%,#000 72%,transparent 100%);
            }
            .hero-visual::before{background:linear-gradient(180deg,rgba(231,244,252,0) 45%, rgba(231,244,252,.55) 75%, #E7F4FC 100%);}
            .hero-inner{max-width:none;padding:1.35rem 0 2rem;}
        }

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

<header class="site-header" id="siteHeader">
    <nav class="navbar navbar-expand-lg navbar-ax">
        <div class="container">
            @include('partials.logo', ['gid' => 'nav'])
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                @include('partials.nav', ['nav' => 'home'])
                <div class="d-flex align-items-center gap-3">
                    <a class="header-phone d-none d-lg-inline" href="tel:+77021105742"><i class="bi bi-telephone-fill me-1"></i>{{ $phonePretty }}</a>
                    <a href="#calc" class="btn btn-orange">Рассчитать стоимость</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<section id="top" class="hero">
    <div class="hero-visual" aria-hidden="true">
        <img src="{{ asset('images/hero-movers.jpg') }}?v=7" alt="Грузчики AsphaltX">
    </div>
    <div class="container">
        <div class="hero-inner">
            <span class="hero-chip"><i class="bi bi-geo-alt-fill"></i> Актау и весь Казахстан</span>
            <div class="hero-copy">
                <h1>Быстрые и надёжные<br>переезды с <span class="ax">AsphaltX</span></h1>
                <p class="hero-lead mb-0">Квартирные, офисные переезды,<br>грузовое такси и междугородние перевозки</p>
            </div>
            <div class="hero-feats">
                <div class="hero-feat"><div class="ic"><i class="bi bi-stopwatch"></i></div><span>Быстрый расчёт цены</span></div>
                <div class="hero-feat"><div class="ic"><i class="bi bi-shield-check"></i></div><span>Аккуратная доставка</span></div>
                <div class="hero-feat"><div class="ic"><i class="bi bi-truck"></i></div><span>Опытные грузчики</span></div>
                <div class="hero-feat"><div class="ic"><i class="bi bi-hand-thumbs-up"></i></div><span>Поддержка 24/7</span></div>
            </div>
        </div>
    </div>
</section>

<section id="prices" class="py-5">
    <div class="container">
        <div class="block-green mb-4">
            <div class="badge-row">
                <span class="pill green"><span class="dot"></span> Фиксированная цена · Под ключ</span>
            </div>
            <h2 class="sec-title">Квартирные переезды</h2>
            <p class="sec-sub mb-3">Переезд под ключ по Актау</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/apt-1.jpg') }}?v=3" alt="1-комнатная квартира"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">1-комнатная квартира</div>
                            <div class="tariff-price">40 000 ₸</div>
                            <div class="tariff-meta">Фургон 3м · 2 грузчика · до 3 ч</div>
                            <a href="{{ $waApt1 }}" class="btn btn-orange btn-sm mt-auto" target="_blank" rel="noopener">Выбрать тариф</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/apt-2.jpg') }}?v=3" alt="2-комнатная квартира"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">2-комнатная квартира</div>
                            <div class="tariff-price">75 000 ₸</div>
                            <div class="tariff-meta">Фургон 4м · 3 грузчика · до 5 ч</div>
                            <a href="{{ $waApt2 }}" class="btn btn-orange btn-sm mt-auto" target="_blank" rel="noopener">Выбрать тариф</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/apt-3.jpg') }}?v=3" alt="3-комнатная квартира"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">3-комнатная квартира</div>
                            <div class="tariff-price">110 000 ₸</div>
                            <div class="tariff-meta">Фургон 4.5м · 4 грузчика</div>
                            <a href="{{ $waApt3 }}" class="btn btn-orange btn-sm mt-auto" target="_blank" rel="noopener">Выбрать тариф</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="block-blue mb-4" id="intercity">
            <div class="badge-row">
                <span class="pill blue"><span class="dot"></span> Индивидуальный расчёт · По договору</span>
            </div>
            <h2 class="sec-title">Частный дом, офис и междугородние перевозки</h2>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/house.jpg') }}?v=3" alt="Частный дом"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">Частный дом / коттедж</div>
                            <div class="tariff-price">от 180 000 ₸</div>
                            <div class="tariff-meta">Выезд технолога бесплатно</div>
                            <a href="{{ $waHouse }}" class="btn btn-blue btn-sm mt-auto" target="_blank" rel="noopener">Рассчитать</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/office.jpg') }}?v=3" alt="Офисный переезд"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">Офисный переезд (B2B)</div>
                            <div class="tariff-price">от 150 000 ₸</div>
                            <div class="tariff-meta">С НДС и без НДС, по договору</div>
                            <a href="{{ $waOffice }}" class="btn btn-blue btn-sm mt-auto" target="_blank" rel="noopener">Заказать переезд</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tariff-card">
                        <div class="tariff-photo"><img src="{{ asset('images/intercity-truck.jpg') }}?v=3" alt="Междугородние перевозки"></div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="tariff-name">Междугородние перевозки</div>
                            <div class="tariff-price" style="font-size:1.15rem;">по расчёту</div>
                            <div class="tariff-meta">Любые города Казахстана</div>
                            <a href="{{ $waIntercity }}" class="btn btn-blue btn-sm mt-auto" target="_blank" rel="noopener">Рассчитать стоимость</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="block-orange" id="taxi">
            <div class="badge-row">
                <span class="pill orange"><span class="dot"></span> Почасовая оплата · От 2 часов</span>
            </div>
            <div class="taxi-row">
                <div class="d-flex align-items-center gap-3">
                    <span class="clock-badge"><i class="bi bi-stopwatch"></i></span>
                    <div>
                        <h2 class="sec-title" style="font-size:1.45rem;">Грузовое такси и грузчики</h2>
                        <p class="sec-sub mb-0">Выбор автомобиля, количества грузчиков и времени.</p>
                    </div>
                </div>
                <div class="taxi-art d-none d-md-block"><img src="{{ asset('images/taxi-truck.jpg') }}?v=5" alt="Грузовое такси"></div>
                <a href="#calc" class="btn btn-orange">Открыть калькулятор</a>
            </div>
        </div>
    </div>
</section>

<section id="how" class="pb-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="sec-title">Как это работает</h2>
            <p class="sec-sub">Четыре шага от заявки до расстановки вещей на новом месте</p>
        </div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="how-card">
                    <div class="how-num">1</div>
                    <h3>Заявка и расчёт</h3>
                    <p>Оставляете форму или звоните — называем цену и слот в тот же день.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="how-card">
                    <div class="how-num">2</div>
                    <h3>Упаковка и погрузка</h3>
                    <p>При необходимости привозим коробки и плёнку, разбираем мебель, поднимаем вещи.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="how-card">
                    <div class="how-num">3</div>
                    <h3>Перевозка</h3>
                    <p>Свой автопарк: от газели до фуры. Маршрут по городу или в другой регион.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="how-card">
                    <div class="how-num">4</div>
                    <h3>Разгрузка под ключ</h3>
                    <p>Заносим, расставляем, собираем мебель. Для компаний — закрывающие документы.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="calc" class="pb-5">
    <div class="container">
        <div class="order-wrap">
            <div class="order-head">
                <h2>Рассчитайте стоимость переезда</h2>
                <p>Заполните форму — мы свяжемся с вами для уточнения деталей.</p>
            </div>
            <div class="order-body">
                <form id="calcForm" method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <select class="d-none" name="move_type" id="moveType">
                        <option value="Квартирный переезд" @selected(old('move_type', 'Квартирный переезд') === 'Квартирный переезд')>Квартирный переезд</option>
                        <option value="Офисный переезд" @selected(old('move_type') === 'Офисный переезд')>Офисный переезд</option>
                        <option value="Грузоперевозки" @selected(old('move_type') === 'Грузоперевозки')>Грузоперевозки</option>
                        <option value="На дачу / в пригород" @selected(old('move_type') === 'На дачу / в пригород')>На дачу / в пригород</option>
                        <option value="Межгород" @selected(old('move_type') === 'Межгород')>Межгород</option>
                        <option value="Только грузчики" @selected(old('move_type') === 'Только грузчики')>Только грузчики</option>
                    </select>
                    <select class="d-none" name="move_size" id="moveSize">
                        <option value="1-комнатная квартира" data-price="40000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size', '1-комнатная квартира') === '1-комнатная квартира')>1-комнатная квартира</option>
                        <option value="2-комнатная квартира" data-price="75000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === '2-комнатная квартира')>2-комнатная квартира</option>
                        <option value="3-комнатная квартира" data-price="110000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === '3-комнатная квартира')>3-комнатная квартира</option>
                        <option value="Частный дом" data-price="180000" data-types="Квартирный переезд,Грузоперевозки,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === 'Частный дом')>Частный дом</option>
                        <option value="Офис" data-price="150000" data-types="Офисный переезд,Грузоперевозки,Межгород,Только грузчики" @selected(old('move_size') === 'Офис')>Офис</option>
                        <option value="Отдельный груз" data-price="25000" data-types="Грузоперевозки,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === 'Отдельный груз')>Отдельный груз</option>
                    </select>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Типы машин</label>
                            <select class="form-select" name="vehicle_type" id="vehicleType" required>
                                <option value="" disabled @selected(! old('vehicle_type'))>Выберите машину</option>
                                @foreach (\App\Services\OrderPricing::VEHICLE_PRICES as $vehicle => $vehiclePrice)
                                    <option value="{{ $vehicle }}" data-price="{{ $vehiclePrice }}" @selected(old('vehicle_type') === $vehicle)>{{ $vehicle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Грузчики</label>
                            <select class="form-select" name="movers_count" id="moversCount">
                                @for ($i = 0; $i <= 10; $i++)
                                    <option value="{{ $i }}" @selected((int) old('movers_count', 0) === $i)>{{ $i }} чел</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Дата переезда</label>
                            <input type="date" class="form-control" name="move_date" id="moveDate" value="{{ old('move_date') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Время</label>
                            <input type="time" class="form-control" name="move_time" id="moveTime" value="{{ old('move_time', '10:00') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Адрес откуда</label>
                            <input type="text" class="form-control" name="from_address" placeholder="г. Актау, мкр. 14, д. 25" id="fromAddr" value="{{ old('from_address') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Этаж откуда</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="number" class="form-control" name="from_floor" id="fromFloor" min="0" max="100" placeholder="0" value="{{ old('from_floor', 0) }}" required>
                                <label class="lift-check mb-0 text-nowrap"><input type="checkbox" class="form-check-input me-1" id="fromLiftCheck" @checked(old('from_elevator', 'Да') !== 'Нет')> Есть лифт</label>
                            </div>
                            <input type="hidden" name="from_elevator" id="fromElevator" value="{{ old('from_elevator', 'Да') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Адрес куда</label>
                            <input type="text" class="form-control" name="to_address" placeholder="г. Актау, мкр. 17, д. 10" id="toAddr" value="{{ old('to_address') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Этаж куда</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="number" class="form-control" name="to_floor" id="toFloor" min="0" max="100" placeholder="0" value="{{ old('to_floor', 0) }}" required>
                                <label class="lift-check mb-0 text-nowrap"><input type="checkbox" class="form-check-input me-1" id="toLiftCheck" @checked(old('to_elevator', 'Да') !== 'Нет')> Есть лифт</label>
                            </div>
                            <input type="hidden" name="to_elevator" id="toElevator" value="{{ old('to_elevator', 'Да') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-block">Дополнительные услуги</label>
                            <div class="extra-grid">
                                @foreach ($extraOptions as $service => $extraPrice)
                                    <div class="form-check">
                                        <input class="form-check-input extra-service" type="checkbox" name="extra_services[]" value="{{ $service }}" data-price="{{ $extraPrice }}" id="extra_{{ $loop->index }}" @checked(in_array($service, $oldExtras, true))>
                                        <label class="form-check-label" for="extra_{{ $loop->index }}">{{ $extraLabels[$service] }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Комментарий</label>
                            <textarea class="form-control" name="comment" rows="4" maxlength="1000" placeholder="Например: диван, шкаф, холодильник, 15 коробок...">{{ old('comment') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="calc-result-box mb-3" id="calcResultBox">
                                <div class="text-secondary" style="font-size:.82rem;">Предварительная стоимость</div>
                                <div class="calc-result-price" id="calcResultPrice">—</div>
                                <div class="text-secondary" style="font-size:.78rem;">Точная цена может уточняться менеджером.</div>
                            </div>
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2 justify-content-end" id="calcActions">
                            <button type="button" class="btn btn-orange px-4" id="btnCalculate">Получить расчёт →</button>
                        </div>
                        <div class="col-md-5 order-step" id="orderNameWrap">
                            <label class="form-label">ФИО</label>
                            <input type="text" class="form-control" name="client_name" placeholder="Иванов Иван Иванович" id="clientName" value="{{ old('client_name') }}">
                        </div>
                        <div class="col-md-4 order-step" id="orderPhoneWrap">
                            <label class="form-label">Номер телефона</label>
                            <input type="tel" class="form-control" name="client_phone" placeholder="+7 700 123 45 67" id="clientPhone" value="{{ old('client_phone') }}" pattern="^\+7\s?\(?\d{3}\)?[\s\-]?\d{3}[\s\-]?\d{2}[\s\-]?\d{2}$" inputmode="tel" autocomplete="tel">
                        </div>
                        <div class="col-md-3 order-step d-flex align-items-end" id="orderSubmitWrap">
                            <button type="submit" class="btn btn-blue px-4 w-100" id="btnOrder">Отправить заявку</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="reviews" class="py-5" style="background:var(--soft);">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="sec-title">Отзывы клиентов</h2>
            <p class="sec-sub">Что говорят жители и компании Актау о нашей работе</p>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    <div class="review-name mb-2">Айбек К., Актау</div>
                    <p class="mb-0">Переезжали из 1 в 2-комнатную. Работа прошла в сроки, без лишней суеты, мебель разобрали и собрали аккуратно. Цену назвали сразу и её не меняли.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    <div class="review-name mb-2">Динара М., частный дом</div>
                    <p class="mb-0">Очень вежливая команда AsphaltX. Перевезли вещи из коттеджа, ничего не повредили. Всё дошло целым, грузчики аккуратные и быстрые.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    <div class="review-name mb-2">ТОО «Стиль-Строй» (Офис)</div>
                    <p class="mb-0">Организовали переезд офиса на 10 рабочих мест в выходной. Всё — по договору, предоставили ЭСФ и акты выполненных работ. Будем сотрудничать дальше.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="faq" class="py-5">
    <div class="container" style="max-width:820px;">
        <div class="text-center mb-4">
            <h2 class="sec-title">Частые вопросы (FAQ)</h2>
            <p class="sec-sub">Отвечаем на популярные вопросы о переездах</p>
        </div>
        <div class="accordion faq-list" id="faqAcc">
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Входит ли сборка и разборка мебели в стоимость пакета?</button></h2>
                <div id="f1" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">В фиксированных квартирных тарифах — базовая погрузка и перевозка. Разборку и сборку мебели можно добавить в заявке отдельной услугой.</div></div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">Как рассчитать стоимость, если переезд займёт больше времени?</button></h2>
                <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Для квартир цена фиксированная в рамках указанного времени. Если объём больше — согласуем доплату заранее. Грузовое такси считается почасово, минимум 2 часа.</div></div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">Предоставляете ли вы упаковочные материалы (коробки, плёнку)?</button></h2>
                <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Да, коробки, стретч и пузырчатую плёнку можно заказать вместе с переездом — отметьте это в форме заявки.</div></div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">Возможно ли заказать переезд в выходные и ночное время?</button></h2>
                <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Да, работаем 7 дней в неделю. Ночные и срочные слоты согласуем по телефону.</div></div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f5">Работаете ли вы по договору с юридическими лицами?</button></h2>
                <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Да, офисные переезды оформляем по договору, с НДС или без НДС, с закрывающими документами.</div></div>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')

<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:0;border-radius:14px;">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;border-radius:50%;background:#E8F8EF;color:#1F9D57;font-size:1.8rem;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 class="mb-2" id="orderSuccessModalLabel" style="font-size:1.35rem;color:var(--navy);">Заявка на переезд отправлена!</h3>
                <p class="mb-4 text-secondary">Мы свяжемся с вами для уточнения деталей.</p>
                <button type="button" class="btn btn-orange px-4" data-bs-dismiss="modal">Хорошо</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('orderSuccessModal');
        if (modalEl && window.bootstrap) new bootstrap.Modal(modalEl).show();
    });
</script>
@endif
<script>
    (function(){
        var form = document.getElementById('calcForm');
        var typeSelect = document.getElementById('moveType');
        var sizeSelect = document.getElementById('moveSize');
        var fromFloor = document.getElementById('fromFloor');
        var toFloor = document.getElementById('toFloor');
        var fromElevator = document.getElementById('fromElevator');
        var toElevator = document.getElementById('toElevator');
        var fromLiftCheck = document.getElementById('fromLiftCheck');
        var toLiftCheck = document.getElementById('toLiftCheck');
        var phoneInput = document.getElementById('clientPhone');
        var extras = document.querySelectorAll('.extra-service');
        var vehicleSelect = document.getElementById('vehicleType');
        var moversSelect = document.getElementById('moversCount');
        var btnCalculate = document.getElementById('btnCalculate');
        var calcActions = document.getElementById('calcActions');
        var resultBox = document.getElementById('calcResultBox');
        var resultPrice = document.getElementById('calcResultPrice');
        var orderSteps = document.querySelectorAll('.order-step');
        var nameInput = document.getElementById('clientName');
        var calculated = false;
        var moverPrice = {{ (int) \App\Services\OrderPricing::MOVER_PRICE }};

        function syncLift(check, hidden){
            if (!check || !hidden) return;
            hidden.value = check.checked ? 'Да' : 'Нет';
        }
        function floorSurcharge(floor, elevator){
            floor = parseInt(floor || '0', 10);
            if (!floor || floor <= 1) return 0;
            if (elevator === 'Нет') return (floor - 1) * 5000;
            return 0;
        }
        function formatPrice(n){ return n.toLocaleString('ru-RU') + ' ₸'; }
        function calcTotal(){
            var total = 0;
            if (sizeSelect) {
                var opt = sizeSelect.options[sizeSelect.selectedIndex];
                if (opt && !opt.disabled) total += parseInt(opt.getAttribute('data-price') || '0', 10);
            }
            if (typeSelect && typeSelect.value === 'Только грузчики') total = Math.round(total * 0.55);
            if (vehicleSelect && vehicleSelect.selectedIndex > 0) {
                var vopt = vehicleSelect.options[vehicleSelect.selectedIndex];
                total += parseInt(vopt.getAttribute('data-price') || '0', 10);
            }
            if (moversSelect) total += (parseInt(moversSelect.value || '0', 10) || 0) * moverPrice;
            total += floorSurcharge(fromFloor && fromFloor.value, fromElevator && fromElevator.value);
            total += floorSurcharge(toFloor && toFloor.value, toElevator && toElevator.value);
            extras.forEach(function(cb){ if (cb.checked) total += parseInt(cb.getAttribute('data-price') || '0', 10); });
            return total;
        }
        function updatePrice(){
            if (!calculated) return;
            syncLift(fromLiftCheck, fromElevator);
            syncLift(toLiftCheck, toElevator);
            if (resultPrice) resultPrice.textContent = formatPrice(calcTotal());
            if (resultBox) resultBox.classList.add('is-visible');
        }
        function showResult(){
            calculated = true;
            updatePrice();
            orderSteps.forEach(function(el){ el.classList.add('is-visible'); });
            if (calcActions) calcActions.style.display = 'none';
            if (nameInput) nameInput.required = true;
            if (phoneInput) phoneInput.required = true;
        }
        function maskPhone(value){
            var digits = value.replace(/\D/g, '');
            if (digits.startsWith('8')) digits = '7' + digits.slice(1);
            if (!digits.startsWith('7')) digits = '7' + digits;
            digits = digits.slice(0, 11);
            var r = '+7';
            if (digits.length > 1) r += ' (' + digits.slice(1, 4);
            if (digits.length >= 4) r += ')';
            if (digits.length > 4) r += ' ' + digits.slice(4, 7);
            if (digits.length > 7) r += '-' + digits.slice(7, 9);
            if (digits.length > 9) r += '-' + digits.slice(9, 11);
            return r;
        }

        function onCalcChange(){ updatePrice(); }
        if (fromLiftCheck) fromLiftCheck.addEventListener('change', onCalcChange);
        if (toLiftCheck) toLiftCheck.addEventListener('change', onCalcChange);
        if (btnCalculate) btnCalculate.addEventListener('click', function(){ if (form && form.reportValidity()) showResult(); });
        if (form) {
            form.addEventListener('submit', function(e){
                syncLift(fromLiftCheck, fromElevator);
                syncLift(toLiftCheck, toElevator);
                if (!calculated) {
                    e.preventDefault();
                    if (form.reportValidity()) showResult();
                }
            });
        }
        @if ($errors->any() || old('client_name') || old('client_phone'))
        showResult();
        @endif
        extras.forEach(function(cb){ cb.addEventListener('change', onCalcChange); });
        [fromFloor, toFloor].forEach(function(el){ if (el) el.addEventListener('input', onCalcChange); });
        [vehicleSelect, moversSelect, typeSelect, sizeSelect].forEach(function(el){
            if (el) el.addEventListener('change', onCalcChange);
        });
        if (phoneInput) {
            phoneInput.addEventListener('input', function(){ phoneInput.value = maskPhone(phoneInput.value); });
            if (phoneInput.value) phoneInput.value = maskPhone(phoneInput.value);
        }

        var navLinks = document.querySelectorAll('.navbar-ax .nav-link');
        var spySections = [
            { id: 'top', nav: 'home' },
            { id: 'prices', nav: 'prices' },
            { id: 'how', nav: 'how' },
            { id: 'faq', nav: 'faq' },
            { id: 'footer', nav: 'footer' }
        ];
        var spyLocked = false;
        var headerEl = document.getElementById('siteHeader');
        function closeMobileNav(){
            var collapse = document.getElementById('mainNav');
            if (collapse && collapse.classList.contains('show') && window.bootstrap) {
                bootstrap.Collapse.getOrCreateInstance(collapse).hide();
            }
        }
        function markNav(current){
            navLinks.forEach(function(link){
                link.classList.toggle('is-active', (link.getAttribute('data-nav') || '') === current);
            });
        }
        function setActiveNav(){
            if (spyLocked) return;
            var y = (headerEl ? headerEl.offsetHeight : 80) + 24;
            var current = 'home';
            spySections.forEach(function(s){
                var el = document.getElementById(s.id);
                if (el && el.getBoundingClientRect().top <= y) current = s.nav;
            });
            var doc = document.documentElement;
            if ((window.innerHeight + window.pageYOffset) >= (doc.scrollHeight - 8)) current = 'footer';
            markNav(current);
        }
        function scrollToNav(key){
            var id = key === 'home' ? 'top' : key;
            var el = document.getElementById(id);
            if (!el) return false;
            spyLocked = true;
            markNav(key);
            var offset = headerEl ? headerEl.offsetHeight : 80;
            var top = el.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            history.replaceState(null, '', key === 'home' ? (location.pathname + location.search) : ('#' + key));
            var done = false;
            var unlock = function(){
                if (done) return;
                done = true;
                spyLocked = false;
                window.removeEventListener('scrollend', unlock);
                setActiveNav();
            };
            window.addEventListener('scrollend', unlock);
            setTimeout(unlock, 1100);
            return true;
        }
        var spyTick = false;
        window.addEventListener('scroll', function(){
            if (spyTick || spyLocked) return;
            spyTick = true;
            requestAnimationFrame(function(){ spyTick = false; setActiveNav(); });
        }, { passive: true });
        window.addEventListener('resize', setActiveNav);
        navLinks.forEach(function(link){
            link.addEventListener('click', function(e){
                var key = link.getAttribute('data-nav') || '';
                closeMobileNav();
                if (key === 'about' || !key) return;
                e.preventDefault();
                scrollToNav(key);
            });
        });
        var startHash = (location.hash || '').replace('#', '');
        if (startHash && ['prices','how','faq','footer'].indexOf(startHash) !== -1) {
            markNav(startHash);
            setTimeout(function(){ scrollToNav(startHash); }, 0);
        } else {
            setActiveNav();
        }
    })();
</script>
</body>
</html>
