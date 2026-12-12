<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Переезд в Актау — AsphaltX | Logistics & Moving';
        $seoDescription = 'Профессиональные переезды в Актау: квартирные, офисные, на дачу и межгород. Упаковка, грузчики, транспорт. Бесплатный расчёт стоимости — AsphaltX.';
        $seoKeywords = 'переезд Актау, AsphaltX, logistics Aktau, квартирный переезд Актау, грузоперевозки Актау, грузчики Актау';
        $seoUrl = url('/');
        $seoImage = asset('images/hero-truck.png');
        $seoPhone = '+77021105742';
        $seoEmail = 'info@asphaltx.kz';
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
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
            'opens' => '08:00',
            'closes' => '22:00',
        ],
        'sameAs' => [],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Услуги переезда в Актау',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Квартирный переезд в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Офисный переезд в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Грузоперевозки в Актау']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Межгородский переезд из Актау']],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Сколько стоит переезд в Актау?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Стоимость зависит от объёма вещей, расстояния и дополнительных услуг. Точную цену вы узнаете после бесплатного расчёта на сайте AsphaltX.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Вы предоставляете упаковочные материалы?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Да, мы предоставляем коробки, плёнку и другие материалы для бережной упаковки ваших вещей.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Можно ли заказать только грузчиков в Актау?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Конечно, вы можете заказать отдельно услугу грузчиков без транспорта или упаковки.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Работаете ли вы между городами из Актау?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Да, мы организуем переезды по Актау и межгородские перевозки по Казахстану.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Как забронировать дату переезда?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Оставьте заявку на сайте или позвоните нам — мы согласуем удобную для вас дату.',
                ],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <style>
        :root{
            --bd-red:#E4363C;
            --bd-red-dark:#C22930;
            --bd-blue:#123E8F;
            --bd-blue-light:#1E56B8;
            --bd-navy:#0B1E3D;
            --bd-ink:#1B2430;
            --bd-muted:#6B7688;
            --bd-bg-soft:#F5F7FB;
            --bd-line:#E7EAF1;
            --radius:14px;
        }
        html{
            scroll-behavior:smooth;
            overflow-x:hidden;
            max-width:100%;
        }
        body{
            font-family:'Inter',sans-serif;
            color:var(--bd-ink);
            background:#fff;
            overflow-x:hidden;
            max-width:100%;
            position:relative;
        }
        h1,h2,h3,h4,.display-font{
            font-family:'Manrope',sans-serif;
            font-weight:800;
            letter-spacing:-0.02em;
        }
        .eyebrow{
            color:var(--bd-red);
            font-weight:700;
            font-size:.8rem;
            letter-spacing:.12em;
            text-transform:uppercase;
        }
        .btn-bd-red{
            background:var(--bd-red);
            border:1px solid var(--bd-red);
            color:#fff;
            font-weight:600;
            padding:.72rem 1.5rem;
            border-radius:9px;
            transition:.2s ease;
        }
        .btn-bd-red:hover{background:var(--bd-red-dark);border-color:var(--bd-red-dark);color:#fff;}
        .btn-bd-outline{
            background:#fff;
            border:1.5px solid var(--bd-blue);
            color:var(--bd-blue);
            font-weight:600;
            padding:.7rem 1.5rem;
            border-radius:9px;
            transition:.2s ease;
        }
        .btn-bd-outline:hover{background:var(--bd-blue);color:#fff;}
        .btn-bd-navy{
            background:var(--bd-navy);
            color:#fff;
            font-weight:600;
            border-radius:9px;
            border:1px solid var(--bd-navy);
        }
        .btn-bd-navy:hover{background:#000;color:#fff;}

        /* Topbar */
        .topbar{
            background:var(--bd-navy);
            color:#C9D2E3;
            font-size:.82rem;
        }
        .topbar a{color:#C9D2E3;text-decoration:none;}
        .topbar a.whatsapp-link,
        .topbar a.whatsapp-link i{color:#25D366;}
        .topbar .divider{opacity:.25;}

        /* Fixed header */
        .site-header{
            position:fixed;
            top:0;
            left:0;
            right:0;
            z-index:1030;
            background:#fff;
        }
        .site-header-spacer{
            height:var(--header-h, 118px);
        }

        /* Navbar */
        .navbar-bd{
            background:#fff;
            border-bottom:1px solid var(--bd-line);
            padding:.9rem 0;
        }
        .brand-mark{
            width:44px;height:44px;
            background:var(--bd-navy);
            border-radius:10px;
            display:flex;align-items:center;justify-content:center;
            color:#fff;
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:.95rem;
            letter-spacing:-.04em;
            line-height:1;
            flex-shrink:0;
        }
        .ax-x{color:var(--bd-red);}
        .brand-title{
            font-family:'Manrope',sans-serif;
            font-weight:800;
            color:var(--bd-navy);
            line-height:1;
            font-size:1.15rem;
        }
        .brand-sub{
            font-size:.62rem;
            letter-spacing:.14em;
            color:var(--bd-muted);
            font-weight:600;
        }
        .navbar-bd .nav-link{
            color:var(--bd-ink);
            font-weight:500;
            font-size:.95rem;
            padding:.5rem 1rem !important;
        }
        .navbar-bd .nav-link.active{color:var(--bd-red);font-weight:600;}

        /* Hero */
        .hero{
            background:linear-gradient(180deg,#FBFCFE 0%, var(--bd-bg-soft) 100%);
            overflow:hidden;
            position:relative;
        }
        .hero-title{
            font-size:clamp(2.1rem,4.2vw,3.1rem);
            line-height:1.1;
            color:var(--bd-navy);
        }
        .hero-title .accent{color:var(--bd-red);}
        .hero-graphic{
            position:relative;
            min-height:460px;
            margin-right:0;
            overflow:hidden;
        }
        .hero-graphic img{
            position:relative;
            z-index:2;
            width:100%;
            max-width:100%;
            height:auto;
            object-fit:contain;
            transform:scale(1.04);
            transform-origin:center center;
        }
        @media (max-width:991.98px){
            .hero-graphic{min-height:320px;}
            .hero-graphic img{transform:none;}
        }
        .feature-mini{
            display:flex;gap:.6rem;align-items:flex-start;
        }
        .feature-mini .ic{
            width:38px;height:38px;border-radius:9px;
            background:#EAF0FC;color:var(--bd-blue);
            display:flex;align-items:center;justify-content:center;
            flex-shrink:0;font-size:1.05rem;
        }
        .feature-mini .ttl{font-weight:600;font-size:.88rem;color:var(--bd-navy);}
        .feature-mini .sub{font-size:.76rem;color:var(--bd-muted);}

        /* Services */
        .svc-card{
            border:1px solid var(--bd-line);
            border-radius:var(--radius);
            padding:1.6rem 1.4rem;
            height:100%;
            transition:.2s ease;
            background:#fff;
        }
        .svc-card:hover{
            box-shadow:0 14px 30px -12px rgba(18,62,143,.18);
            border-color:transparent;
            transform:translateY(-3px);
        }
        .svc-icon{
            width:50px;height:50px;
            border-radius:12px;
            display:flex;align-items:center;justify-content:center;
            font-size:1.3rem;margin-bottom:1rem;
        }
        .svc-icon.red{background:#FDE9E9;color:var(--bd-red);}
        .svc-icon.blue{background:#E7EEFB;color:var(--bd-blue);}
        .svc-card h5{font-size:1.02rem;font-weight:700;color:var(--bd-navy);}
        .svc-card p{font-size:.86rem;color:var(--bd-muted);}
        .svc-link{
            font-size:.85rem;font-weight:600;color:var(--bd-red);text-decoration:none;
        }
        .svc-link:hover{color:var(--bd-red-dark);}

        /* Prices */
        .price-card{
            background:#fff;
            border:1px solid var(--bd-line);
            border-radius:var(--radius);
            padding:1.4rem 1.25rem;
            height:100%;
            transition:.2s ease;
        }
        .price-card:hover{
            border-color:transparent;
            box-shadow:0 14px 30px -12px rgba(18,62,143,.18);
            transform:translateY(-3px);
        }
        .price-card .price-title{
            font-weight:700;
            color:var(--bd-navy);
            font-size:1rem;
            margin-bottom:.35rem;
        }
        .price-card .price-from{
            font-size:.78rem;
            color:var(--bd-muted);
            margin-bottom:.15rem;
        }
        .price-card .price-value{
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:1.45rem;
            color:var(--bd-blue);
            line-height:1.2;
        }
        .price-card .price-note{
            font-size:.78rem;
            color:var(--bd-muted);
            margin-top:.55rem;
        }
        .price-extra{
            background:#fff;
            border:1px solid var(--bd-line);
            border-radius:12px;
            padding:.85rem 1rem;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:.75rem;
            height:100%;
        }
        .price-extra span{font-size:.9rem;color:var(--bd-ink);}
        .price-extra strong{color:var(--bd-navy);white-space:nowrap;}

        /* How it works */
        .steps-wrap{position:relative;}
        .step-circle{
            width:76px;height:76px;
            border-radius:50%;
            background:#fff;
            border:1px solid var(--bd-line);
            box-shadow:0 8px 20px -10px rgba(11,30,61,.15);
            display:flex;align-items:center;justify-content:center;
            font-size:1.5rem;color:var(--bd-red);
            margin:0 auto 1rem auto;
            position:relative;z-index:2;
        }
        .step-num{
            font-family:'Manrope',sans-serif;
            font-weight:800;color:var(--bd-red);
            font-size:.85rem;
        }
        .step-line{
            position:absolute;top:38px;left:12%;right:12%;
            height:2px;background-image:linear-gradient(to right, var(--bd-line) 50%, transparent 50%);
            background-size:12px 2px;
            z-index:1;
        }
        .step-title{font-weight:700;color:var(--bd-navy);font-size:.98rem;}
        .step-sub{font-size:.82rem;color:var(--bd-muted);}

        /* Calculator */
        .calc-side{
            background:linear-gradient(160deg,var(--bd-blue) 0%, #0E3070 100%);
            border-radius:var(--radius) 0 0 var(--radius);
            color:#fff;
            padding:2.4rem 2rem;
        }
        .calc-side .check-item{font-size:.9rem;display:flex;gap:.55rem;align-items:center;margin-bottom:.5rem;}
        .calc-side .check-item i{color:#7FE0A8;}
        .calc-form{
            background:#fff;
            border:1px solid var(--bd-line);
            border-radius:0 var(--radius) var(--radius) 0;
            padding:2.4rem 2rem;
        }
        .form-label{font-size:.82rem;font-weight:600;color:var(--bd-navy);}
        .form-control,.form-select{
            border-radius:8px;border-color:var(--bd-line);
            font-size:.92rem;padding:.6rem .8rem;
        }
        .form-control:focus,.form-select:focus{
            border-color:var(--bd-blue);
            box-shadow:0 0 0 .2rem rgba(18,62,143,.12);
        }
        .addr-meta{
            display:flex;
            align-items:center;
            flex-wrap:wrap;
            gap:.55rem 1rem;
            margin-top:.55rem;
        }
        .addr-meta .meta-item{
            display:flex;
            align-items:center;
            gap:.4rem;
        }
        .addr-meta .meta-label{
            font-size:.8rem;
            font-weight:600;
            color:var(--bd-navy);
            white-space:nowrap;
        }
        .addr-meta .form-control,
        .addr-meta .form-select{
            width:auto;
            min-width:0;
            padding:.35rem .55rem;
            font-size:.85rem;
        }
        .addr-meta .meta-floor{width:64px;}
        .addr-meta .meta-lift{width:88px;}
        .extra-services{
            border:1px solid var(--bd-line);
            border-radius:10px;
            padding:1rem 1.1rem;
            background:#FAFBFE;
        }
        .extra-services .form-label{margin-bottom:.85rem;}
        .extra-services .form-check{
            margin-bottom:.45rem;
        }
        .extra-services .form-check-input{
            width:1.05rem;height:1.05rem;
            border-color:#C5CDD9;
            margin-top:.2rem;
        }
        .extra-services .form-check-input:checked{
            background-color:var(--bd-blue);
            border-color:var(--bd-blue);
        }
        .extra-services .form-check-label{
            font-size:.9rem;
            color:var(--bd-ink);
        }
        .calc-preview{
            background:#F0F4FC;
            border:1px solid #D6E0F2;
            border-radius:10px;
            padding:.75rem 1rem;
            font-size:.95rem;
            color:var(--bd-navy);
        }
        .calc-preview strong{color:var(--bd-red);font-size:1.1rem;}
        .calc-result-box{
            display:none;
            background:#F0F4FC;
            border:1px solid #D6E0F2;
            border-radius:12px;
            padding:1.15rem 1.25rem;
        }
        .calc-result-box.is-visible{display:block;}
        .calc-result-box .calc-result-label{
            font-size:.85rem;
            color:var(--bd-muted);
            margin-bottom:.25rem;
        }
        .calc-result-box .calc-result-price{
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:1.55rem;
            color:#1F9D57;
            line-height:1.2;
            margin-bottom:.35rem;
        }
        .calc-result-box .calc-result-note{
            font-size:.82rem;
            color:var(--bd-muted);
            margin-bottom:1rem;
        }
        @media (max-width: 991.98px){
            .calc-side{border-radius:var(--radius) var(--radius) 0 0;}
            .calc-form{border-radius:0 0 var(--radius) var(--radius);}
        }

        /* Testimonials */
        .reviews-wrap{position:relative;}
        .review-card{
            border:1px solid var(--bd-line);
            border-radius:12px;
            padding:1.35rem 1.4rem;
            height:100%;
            background:#fff;
            box-shadow:0 4px 18px rgba(11,30,61,.04);
            display:flex;
            flex-direction:column;
        }
        .review-card .stars{
            color:var(--bd-red);
            font-size:.92rem;
            letter-spacing:.08em;
            margin-bottom:.75rem;
        }
        .review-card .stars i{margin-right:1px;}
        .review-card p.quote{
            font-size:.92rem;
            color:var(--bd-ink);
            line-height:1.55;
            flex:1;
            margin-bottom:1.1rem;
        }
        .review-avatar{
            width:42px;height:42px;border-radius:50%;
            object-fit:cover;
            flex-shrink:0;
            border:2px solid #fff;
            box-shadow:0 0 0 1px var(--bd-line);
        }
        .review-carousel{position:relative;padding:0 1.75rem;}
        .review-carousel .carousel-control-prev,
        .review-carousel .carousel-control-next{
            width:32px;height:32px;
            top:42%;transform:translateY(-50%);
            bottom:auto;
            background:transparent;
            opacity:1;
            color:#9AA3B2;
            font-size:1.4rem;
        }
        .review-carousel .carousel-control-prev{left:0;}
        .review-carousel .carousel-control-next{right:0;}
        .review-carousel .carousel-control-prev:hover,
        .review-carousel .carousel-control-next:hover{color:var(--bd-navy);}
        .review-carousel .carousel-indicators{
            position:relative;
            margin:1.1rem 0 0;
        }
        .review-carousel .carousel-indicators [data-bs-target]{
            width:8px;height:8px;border-radius:50%;
            background:#D5DBE6;opacity:1;border:0;
            margin:0 4px;
        }
        .review-carousel .carousel-indicators .active{background:var(--bd-red);}

        /* FAQ */
        .faq-list .accordion-item{
            border:0;
            border-bottom:1px solid var(--bd-line);
            border-radius:0 !important;
            margin-bottom:0;
            background:transparent;
            overflow:visible;
        }
        .faq-list .accordion-item:last-child{border-bottom:0;}
        .faq-list .accordion-button{
            font-weight:600;font-size:.92rem;color:var(--bd-navy);
            background:transparent;padding:.95rem 0;
            box-shadow:none !important;
        }
        .faq-list .accordion-button:not(.collapsed){
            background:transparent;color:var(--bd-red);
        }
        .faq-list .accordion-button:focus{box-shadow:none;}
        .faq-list .accordion-button::after{
            background-size:1rem;
            width:1rem;height:1rem;
        }
        .faq-list .accordion-body{
            padding:0 0 1rem;font-size:.88rem;color:var(--bd-muted);
        }

        /* Discount card */
        .discount-card{
            background:linear-gradient(160deg,var(--bd-red) 0%, var(--bd-red-dark) 100%);
            border-radius:var(--radius);
            color:#fff;padding:1.8rem 1.5rem 1.2rem;
            height:100%;
            min-height:280px;
            display:flex;flex-direction:column;
            position:relative;
            overflow:hidden;
        }
        .discount-card h3{
            font-size:1.55rem;line-height:1.2;margin-bottom:.65rem;
        }
        .discount-card .discount-copy{
            font-size:.9rem;opacity:.92;margin-bottom:1.25rem;
        }
        .discount-card .btn{align-self:flex-start;z-index:2;}
        .discount-card .discount-visual{
            margin-top:auto;
            align-self:center;
            width:90%;
            max-width:170px;
            z-index:1;
        }
        .discount-card .discount-visual img{
            width:100%;height:auto;display:block;
        }

        /* CTA */
        .cta-band{
            background:linear-gradient(120deg,var(--bd-blue) 0%, #0E3070 100%);
            color:#fff;
            border-radius:var(--radius);
        }

        /* Footer */
        footer{
            background:var(--bd-navy);
            color:#B9C3D6;
            font-size:.88rem;
        }
        footer h6{color:#fff;font-weight:700;font-size:.9rem;margin-bottom:1rem;}
        footer a{color:#B9C3D6;text-decoration:none;}
        footer a:hover{color:#fff;}
        .footer-map{
            border-radius:10px;overflow:hidden;height:150px;
            background:#152A4E;
            display:flex;align-items:center;justify-content:center;
            color:#5C6E90;font-size:1.6rem;
        }
        .social-dot{
            width:34px;height:34px;border-radius:50%;
            background:#152A4E;color:#fff;
            display:flex;align-items:center;justify-content:center;
            transition:.2s ease;
        }
        .social-dot:hover{background:var(--bd-blue);}
        section{scroll-margin-top:130px;}
    </style>
</head>
<body>

<!-- Fixed header -->
<header class="site-header" id="siteHeader">
    <div class="topbar py-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span><i class="bi bi-clock me-1"></i>Работаем 7 дней в неделю</span>
                <span class="divider d-none d-sm-inline">|</span>
                <span class="d-none d-sm-inline"><i class="bi bi-geo-alt me-1"></i>Переезды в Актау и области</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="tel:+77021105742"><i class="bi bi-telephone-fill me-1"></i>+7 (702) 110-57-42</a>
                <a href="#" class="whatsapp-link d-none d-sm-inline"><i class="bi bi-whatsapp"></i></a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-bd">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
                <span class="brand-mark" aria-hidden="true">AX</span>
                <span>
            <span class="brand-title d-block">Asphalt<span class="ax-x">X</span></span>
            <span class="brand-sub">Logistics &amp; Moving</span>
          </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-1">
                    <li class="nav-item"><a class="nav-link active" href="#top">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Услуги</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how">Как это работает</a></li>
                    <li class="nav-item"><a class="nav-link" href="#prices">Цены</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reviews">О нас</a></li>
                    <li class="nav-item"><a class="nav-link" href="#footer">Контакты</a></li>
                </ul>
                <a href="#calc" class="btn btn-bd-red">Рассчитать стоимость</a>
            </div>
        </div>
    </nav>
</header>
<div class="site-header-spacer" id="siteHeaderSpacer" aria-hidden="true"></div>

<!-- Hero -->
<section id="top" class="hero py-5 py-lg-6">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="eyebrow mb-2">Переезды в Актау</p>
                <h1 class="hero-title mb-3">Переезд без стресса<br>и <span class="accent">лишних хлопот</span></h1>
                <p class="text-secondary mb-4" style="font-size:1.02rem;max-width:480px;">
                    Квартирные и офисные переезды в Актау любой сложности. Упаковка, транспорт, грузчики и полная организация под ключ.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="#calc" class="btn btn-bd-red btn-lg">Рассчитать стоимость</a>
                    <a href="#services" class="btn btn-bd-outline btn-lg">Наши услуги</a>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="feature-mini">
                            <span class="ic"><i class="bi bi-shield-check"></i></span>
                            <div><div class="ttl">Бережная перевозка</div><div class="sub">Ваши вещи в безопасности</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-mini">
                            <span class="ic"><i class="bi bi-people"></i></span>
                            <div><div class="ttl">Опытные грузчики</div><div class="sub">Профессиональная команда</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-mini">
                            <span class="ic"><i class="bi bi-briefcase"></i></span>
                            <div><div class="ttl">Прозрачные цены</div><div class="sub">Без скрытых платежей</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-mini">
                            <span class="ic"><i class="bi bi-shield-plus"></i></span>
                            <div><div class="ttl">Страхование груза</div><div class="sub">Полная ответственность</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-graphic d-flex align-items-center justify-content-center">
                    <img src="{{ asset('images/hero-truck.png') }}" alt="AsphaltX — переезд без стресса" width="720" height="405" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section id="services" class="py-5 py-lg-6">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width:600px;">
            <p class="eyebrow mb-2">Наши услуги</p>
            <h2 class="mb-3" style="color:var(--bd-navy);">Мы берём на себя всё</h2>
            <p class="text-secondary mx-auto" style="max-width:540px;font-size:.95rem;">Полный спектр услуг для переезда в Актау — от упаковки до разгрузки на новом месте.</p>
            <p class="text-secondary">Выберите необходимые услуги, а мы организуем переезд от начала до конца.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon red"><i class="bi bi-house-door-fill"></i></div>
                    <h5>Квартирный переезд</h5>
                    <p>Переезд квартиры с полной разборкой, упаковкой и сборкой мебели.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon blue"><i class="bi bi-building"></i></div>
                    <h5>Офисный переезд</h5>
                    <p>Организуем переезд офиса с минимальным простоем вашего бизнеса.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon red"><i class="bi bi-box-seam-fill"></i></div>
                    <h5>Упаковка вещей</h5>
                    <p>Профессиональная упаковка мебели, техники и личных вещей.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon blue"><i class="bi bi-truck"></i></div>
                    <h5>Грузоперевозки</h5>
                    <p>Перевозка мебели, техники и других грузов по городу и между городами.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon red"><i class="bi bi-tools"></i></div>
                    <h5>Разборка и сборка</h5>
                    <p>Разберём мебель перед переездом и соберём на новом месте.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="svc-card">
                    <div class="svc-icon blue"><i class="bi bi-shield-check"></i></div>
                    <h5>Страхование груза</h5>
                    <p>Ваш груз застрахован на каждом этапе перевозки и переезда.</p>
                    <a href="#" class="svc-link">Подробнее →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it works -->
<section id="how" class="py-5 py-lg-6" style="background:var(--bd-bg-soft);">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width:600px;">
            <p class="eyebrow mb-2">Как это работает</p>
            <h2 style="color:var(--bd-navy);">Переезд в 4 простых шага</h2>
        </div>
        <div class="row steps-wrap g-4">
            <div class="step-line d-none d-md-block"></div>
            <div class="col-6 col-md-3 text-center">
                <div class="step-num mb-1">01</div>
                <div class="step-circle"><i class="bi bi-chat-dots"></i></div>
                <div class="step-title">Оставляете заявку</div>
                <div class="step-sub">Вы звоните или оставляете заявку на сайте.</div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="step-num mb-1">02</div>
                <div class="step-circle"><i class="bi bi-calculator"></i></div>
                <div class="step-title">Получаете расчёт</div>
                <div class="step-sub">Мы рассчитываем стоимость и согласовываем детали.</div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="step-num mb-1">03</div>
                <div class="step-circle"><i class="bi bi-box2"></i></div>
                <div class="step-title">Упаковываем</div>
                <div class="step-sub">Профессионально упаковываем и подготавливаем вещи.</div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="step-num mb-1">04</div>
                <div class="step-circle"><i class="bi bi-truck"></i></div>
                <div class="step-title">Переезжаем</div>
                <div class="step-sub">Аккуратно перевозим и разгружаем на новом месте.</div>
            </div>
        </div>
    </div>
</section>

<!-- Prices -->
<section id="prices" class="py-5 py-lg-6">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width:620px;">
            <p class="eyebrow mb-2">Тарифы в Актау</p>
            <h2 style="color:var(--bd-navy);">Цены на переезд</h2>
            <p class="text-secondary mb-0 mt-2" style="font-size:.95rem;">
                Базовая стоимость переезда в Актау зависит от объёма. Точную цену рассчитайте в форме ниже — с учётом этажа, лифта и доп. услуг.
            </p>
        </div>

        <div class="row g-3 g-lg-4 mb-4">
            @foreach ([
                '1-комнатная квартира' => 180000,
                '2-комнатная квартира' => 240000,
                '3-комнатная квартира' => 320000,
                'Частный дом' => 420000,
                'Офис' => 450000,
                'Отдельный груз' => 90000,
            ] as $title => $price)
                <div class="col-md-6 col-lg-4">
                    <div class="price-card">
                        <div class="price-title">{{ $title }}</div>
                        <div class="price-from">от</div>
                        <div class="price-value">{{ number_format($price, 0, '', ' ') }} ₸</div>
                        <div class="price-note">Базовая стоимость переезда</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mb-2">
            <h3 style="color:var(--bd-navy);font-size:1.15rem;">Дополнительные услуги</h3>
        </div>
        <div class="row g-2 g-md-3 mb-4">
            @foreach ([
                'Упаковка вещей' => 25000,
                'Коробки' => 8000,
                'Стретч-плёнка' => 5000,
                'Пузырчатая плёнка' => 7000,
                'Разборка мебели' => 15000,
                'Сборка мебели' => 15000,
            ] as $title => $price)
                <div class="col-md-6 col-lg-4">
                    <div class="price-extra">
                        <span>{{ $title }}</span>
                        <strong>+{{ number_format($price, 0, '', ' ') }} ₸</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="#calc" class="btn btn-bd-red btn-lg">Рассчитать стоимость</a>
        </div>
    </div>
</section>

<!-- Calculator -->
<section id="calc" class="py-5 py-lg-6" style="background:var(--bd-bg-soft);">
    <div class="container py-4">
        <div class="row g-0 shadow-sm" style="border-radius:var(--radius);overflow:hidden;">
            <div class="col-lg-4 calc-side">
                <h3 class="mb-3" style="font-size:1.6rem;">Рассчитайте стоимость переезда</h3>
                <p style="font-size:.92rem;opacity:.9;">Заполните несколько полей и мы свяжемся с вами для уточнения деталей.</p>
                <div class="mt-4">
                    <div class="check-item"><i class="bi bi-check-circle-fill"></i> Бесплатный расчёт</div>
                    <div class="check-item"><i class="bi bi-check-circle-fill"></i> Без скрытых платежей</div>
                    <div class="check-item"><i class="bi bi-check-circle-fill"></i> Быстрый ответ</div>
                </div>
            </div>
            <div class="col-lg-8 calc-form">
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
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Откуда</label>
                            <input type="text" class="form-control" name="from_address" placeholder="Адрес отправления" id="fromAddr" value="{{ old('from_address') }}" required>
                            <div class="addr-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Этаж:</span>
                                    <input type="number" class="form-control meta-floor" name="from_floor" id="fromFloor" min="0" max="100" placeholder="0" value="{{ old('from_floor') }}" required>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Лифт:</span>
                                    <select class="form-select meta-lift" name="from_elevator" id="fromElevator">
                                        <option value="Да" @selected(old('from_elevator', 'Да') === 'Да')>Да</option>
                                        <option value="Нет" @selected(old('from_elevator') === 'Нет')>Нет</option>
                                        <option value="Грузовой" @selected(old('from_elevator') === 'Грузовой')>Грузовой</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Куда</label>
                            <input type="text" class="form-control" name="to_address" placeholder="Адрес назначения" id="toAddr" value="{{ old('to_address') }}" required>
                            <div class="addr-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Этаж:</span>
                                    <input type="number" class="form-control meta-floor" name="to_floor" id="toFloor" min="0" max="100" placeholder="0" value="{{ old('to_floor') }}" required>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Лифт:</span>
                                    <select class="form-select meta-lift" name="to_elevator" id="toElevator">
                                        <option value="Да" @selected(old('to_elevator', 'Да') === 'Да')>Да</option>
                                        <option value="Нет" @selected(old('to_elevator') === 'Нет')>Нет</option>
                                        <option value="Грузовой" @selected(old('to_elevator') === 'Грузовой')>Грузовой</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Тип переезда</label>
                            <select class="form-select" name="move_type" id="moveType">
                                <option value="Квартирный переезд" @selected(old('move_type', 'Квартирный переезд') === 'Квартирный переезд')>Квартирный переезд</option>
                                <option value="Офисный переезд" @selected(old('move_type') === 'Офисный переезд')>Офисный переезд</option>
                                <option value="Грузоперевозки" @selected(old('move_type') === 'Грузоперевозки')>Грузоперевозки</option>
                                <option value="На дачу / в пригород" @selected(old('move_type') === 'На дачу / в пригород')>На дачу / в пригород</option>
                                <option value="Межгород" @selected(old('move_type') === 'Межгород')>Межгород</option>
                                <option value="Только грузчики" @selected(old('move_type') === 'Только грузчики')>Только грузчики</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Размер</label>
                            <select class="form-select" name="move_size" id="moveSize">
                                <option value="1-комнатная квартира" data-price="180000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === '1-комнатная квартира')>1-комнатная квартира</option>
                                <option value="2-комнатная квартира" data-price="240000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === '2-комнатная квартира')>2-комнатная квартира</option>
                                <option value="3-комнатная квартира" data-price="320000" data-types="Квартирный переезд,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === '3-комнатная квартира')>3-комнатная квартира</option>
                                <option value="Частный дом" data-price="420000" data-types="Квартирный переезд,Грузоперевозки,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === 'Частный дом')>Частный дом</option>
                                <option value="Офис" data-price="450000" data-types="Офисный переезд,Грузоперевозки,Межгород,Только грузчики" @selected(old('move_size') === 'Офис')>Офис</option>
                                <option value="Отдельный груз" data-price="90000" data-types="Грузоперевозки,На дачу / в пригород,Межгород,Только грузчики" @selected(old('move_size') === 'Отдельный груз')>Отдельный груз</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Дата переезда</label>
                            <input type="date" class="form-control" name="move_date" id="moveDate" value="{{ old('move_date') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Время</label>
                            <input type="time" class="form-control" name="move_time" id="moveTime" value="{{ old('move_time') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Имя</label>
                            <input type="text" class="form-control" name="client_name" placeholder="Ваше имя" id="clientName" value="{{ old('client_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Номер телефона</label>
                            <input type="tel" class="form-control" name="client_phone" placeholder="+7 (700) 123-45-67" id="clientPhone" value="{{ old('client_phone') }}" required pattern="^\+7\s?\(?\d{3}\)?[\s\-]?\d{3}[\s\-]?\d{2}[\s\-]?\d{2}$" inputmode="tel" autocomplete="tel">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Комментарий (необязательно)</label>
                            <textarea class="form-control" name="comment" rows="2" placeholder="Например: есть диван — 1, шкаф — 2, холодильник — 1, коробки — 15.">{{ old('comment') }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="extra-services">
                                <label class="form-label d-block">Дополнительные услуги</label>
                                <div class="row g-2">
                                    @php
                                        $extraOptions = [
                                            'Упаковка вещей' => 25000,
                                            'Коробки' => 8000,
                                            'Стретч-плёнка' => 5000,
                                            'Пузырчатая плёнка' => 7000,
                                            'Разборка мебели' => 15000,
                                            'Сборка мебели' => 15000,
                                        ];
                                        $oldExtras = old('extra_services', []);
                                    @endphp
                                    @foreach ($extraOptions as $service => $extraPrice)
                                        <div class="col-sm-6 col-lg-4">
                                            <div class="form-check">
                                                <input class="form-check-input extra-service" type="checkbox" name="extra_services[]" value="{{ $service }}" data-price="{{ $extraPrice }}" id="extra_{{ $loop->index }}" @checked(in_array($service, $oldExtras, true))>
                                                <label class="form-check-label" for="extra_{{ $loop->index }}">{{ $service }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-bd-red w-100 py-2" id="btnCalculate">Получить расчёт</button>
                        </div>
                        <div class="col-12" id="calcResult">
                            <div class="calc-result-box" id="calcResultBox">
                                <div class="calc-result-label">Предварительная стоимость</div>
                                <div class="calc-result-price" id="calcResultPrice">—</div>
                                <div class="calc-result-note">Точная цена может уточняться менеджером после осмотра объёма.</div>
                                <button type="submit" class="btn btn-bd-navy w-100 py-2" id="btnOrder">Заказать переезд</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials + FAQ + Discount -->
<section id="reviews" class="py-5 py-lg-6" style="background:var(--bd-bg-soft);">
    <div class="container py-4">
        <div class="row g-4 g-xl-5 align-items-start">
            <div class="col-xl-7 col-lg-12">
                <p class="eyebrow mb-2">Нам доверяют</p>
                <h2 class="mb-4" style="color:var(--bd-navy);font-size:1.7rem;">Что говорят клиенты</h2>

                <div id="reviewCarousel" class="carousel slide review-carousel" data-bs-ride="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Переезжали из 2-комнатной квартиры. Всё сделали быстро и аккуратно. Спасибо команде AsphaltX!»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-1.png') }}" alt="Айдана К." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Айдана К.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Отличный сервис! Приехали вовремя, цена оговоренная не менялась. Рекомендую!»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-2.png') }}" alt="Руслан Т." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Руслан Т.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Переезд офиса прошёл идеально. Ребята настоящие профессионалы!»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-3.png') }}" alt="Данияр М." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Данияр М.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Перевозили 3-комнатную квартиру. Всё упаковали сами, ничего не повредили. Очень довольны!»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-2.png') }}" alt="Ерлан С." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Ерлан С.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Отличный сервис! Огромное спасибо за аккуратность и вежливость. Буду рекомендовать друзьям.»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-1.png') }}" alt="Камила А." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Камила А.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="review-card">
                                        <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                        <p class="quote">«Переезд очень быстро организовали. Цена прозрачная, сроки соблюли. Спасибо AsphaltX!»</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/avatar-3.png') }}" alt="Нурлан Б." class="review-avatar" width="42" height="42">
                                            <div>
                                                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">Нурлан Б.</div>
                                                <div class="text-secondary" style="font-size:.75rem;">Актау</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        <span class="visually-hidden">Назад</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        <span class="visually-hidden">Вперёд</span>
                    </button>
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Слайд 1"></button>
                        <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="1" aria-label="Слайд 2"></button>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-7">
                <p class="eyebrow mb-2">Вопросы</p>
                <h2 class="mb-3" style="color:var(--bd-navy);font-size:1.7rem;">Частые вопросы</h2>
                <div class="accordion faq-list" id="faqAcc">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Сколько стоит переезд?</button>
                        </h2>
                        <div id="f1" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                            <div class="accordion-body">Стоимость переезда в Актау зависит от объёма вещей, расстояния и дополнительных услуг. Точную цену вы узнаете после бесплатного расчёта.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">Вы предоставляете упаковочные материалы?</button>
                        </h2>
                        <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                            <div class="accordion-body">Да, мы предоставляем коробки, плёнку и другие материалы для бережной упаковки ваших вещей.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">Можно ли заказать только грузчиков?</button>
                        </h2>
                        <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                            <div class="accordion-body">Конечно, вы можете заказать отдельно услугу грузчиков без транспорта или упаковки.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">Работаете ли вы между городами?</button>
                        </h2>
                        <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                            <div class="accordion-body">Да, мы организуем переезды по Актау и межгородские перевозки по Казахстану.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f5">Как забронировать дату переезда?</button>
                        </h2>
                        <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                            <div class="accordion-body">Оставьте заявку на сайте или позвоните нам — мы согласуем удобную для вас дату.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-5">
                <div class="discount-card">
                    <div>
                        <h3>Скидка 10% на первый переезд</h3>
                        <p class="discount-copy">Оставьте заявку сейчас и получите скидку!</p>
                        <a href="#calc" class="btn btn-bd-navy btn-sm px-3">Получить скидку</a>
                    </div>
                    <div class="discount-visual">
                        <img src="{{ asset('images/discount-boxes.png') }}?v=3" alt="Коробки и растение" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container py-3">
        <div class="cta-band p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md-8">
                    <h3 class="mb-2" style="font-size:1.6rem;">Готовы к переезду?</h3>
                    <p class="mb-0" style="opacity:.9;">Оставьте заявку прямо сейчас и получите бесплатный расчёт стоимости.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="#calc" class="btn btn-bd-red btn-lg">Рассчитать стоимость</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="footer" class="pt-5 pb-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <a class="navbar-brand d-flex align-items-center gap-2 mb-3" href="#top">
                    <span class="brand-mark" aria-hidden="true">AX</span>
                    <span>
            <span class="brand-title d-block" style="color:#fff;">Asphalt<span class="ax-x">X</span></span>
            <span class="brand-sub">Logistics &amp; Moving</span>
          </span>
                </a>
                <p style="max-width:280px;">Профессиональные переезды в Актау и по Мангистауской области.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="social-dot"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-dot"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-dot"><i class="bi bi-telegram"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Услуги</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="#services">Квартирный переезд</a></li>
                    <li><a href="#services">Офисный переезд</a></li>
                    <li><a href="#services">Упаковка вещей</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Компания</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="#top">О нас</a></li>
                    <li><a href="#reviews">Отзывы</a></li>
                    <li><a href="#prices">Цены</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Мы в Актау</h6>
                <div class="footer-map"><i class="bi bi-geo-alt"></i><span style="font-size:.85rem;margin-left:.35rem;">Актау</span></div>
            </div>
        </div>
        <div class="row g-2 pt-3 border-top" style="border-color:#152A4E !important;">
            <div class="col-md-6" style="font-size:.8rem;">© 2026 AsphaltX. Все права защищены.</div>
            <div class="col-md-6 text-md-end" style="font-size:.8rem;">
                <a href="tel:+77021105742" class="me-3"><i class="bi bi-telephone-fill me-1"></i>+7 (702) 110-57-42</a>
                <a href="mailto:info@asphaltx.kz"><i class="bi bi-envelope-fill me-1"></i>info@asphaltx.kz</a>
            </div>
        </div>
    </div>
</footer>

<!-- Order success modal -->
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:0;border-radius:14px;overflow:hidden;">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:64px;height:64px;border-radius:50%;background:#E8F8EF;color:#1F9D57;font-size:1.8rem;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 class="mb-2" id="orderSuccessModalLabel" style="font-size:1.35rem;color:var(--bd-navy);">Заявка на переезд отправлена!</h3>
                <p class="mb-4 text-secondary" style="font-size:.95rem;">Мы свяжемся с вами для уточнения деталей.</p>
                <button type="button" class="btn btn-bd-red px-4" data-bs-dismiss="modal">Хорошо</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function(){
        var header = document.getElementById('siteHeader');
        var spacer = document.getElementById('siteHeaderSpacer');
        function syncHeaderHeight(){
            if (!header || !spacer) return;
            var h = header.offsetHeight;
            spacer.style.height = h + 'px';
            document.documentElement.style.setProperty('--header-h', h + 'px');
        }
        syncHeaderHeight();
        window.addEventListener('resize', syncHeaderHeight);
        var navCollapse = document.getElementById('mainNav');
        if (navCollapse) {
            navCollapse.addEventListener('shown.bs.collapse', syncHeaderHeight);
            navCollapse.addEventListener('hidden.bs.collapse', syncHeaderHeight);
        }
    })();
</script>
@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('orderSuccessModal');
        if (modalEl && window.bootstrap) {
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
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
        var phoneInput = document.getElementById('clientPhone');
        var extras = document.querySelectorAll('.extra-service');
        var btnCalculate = document.getElementById('btnCalculate');
        var resultBox = document.getElementById('calcResultBox');
        var resultPrice = document.getElementById('calcResultPrice');
        var calculated = false;

        function floorSurcharge(floor, elevator){
            floor = parseInt(floor || '0', 10);
            if (!floor || floor <= 1) return 0;
            if (elevator === 'Нет') return (floor - 1) * 5000;
            // if (elevator === 'Грузовой') return (floor - 1) * 2000;
            return 0;
        }

        function formatPrice(n){
            return n.toLocaleString('ru-RU') + ' ₸';
        }

        function calcTotal(){
            if (!sizeSelect) return 0;
            var opt = sizeSelect.options[sizeSelect.selectedIndex];
            if (!opt || opt.disabled) return 0;
            var total = parseInt(opt.getAttribute('data-price') || '0', 10);
            if (typeSelect && typeSelect.value === 'Только грузчики') {
                total = Math.round(total * 0.55);
            }
            total += floorSurcharge(fromFloor && fromFloor.value, fromElevator && fromElevator.value);
            total += floorSurcharge(toFloor && toFloor.value, toElevator && toElevator.value);
            extras.forEach(function(cb){
                if (cb.checked) total += parseInt(cb.getAttribute('data-price') || '0', 10);
            });
            return total;
        }

        function syncSizes(){
            if (!typeSelect || !sizeSelect) return;
            var type = typeSelect.value;
            var firstVisible = null;
            Array.prototype.forEach.call(sizeSelect.options, function(opt){
                var types = (opt.getAttribute('data-types') || '').split(',');
                var ok = types.indexOf(type) !== -1;
                opt.hidden = !ok;
                opt.disabled = !ok;
                if (ok && !firstVisible) firstVisible = opt.value;
            });
            var selected = sizeSelect.options[sizeSelect.selectedIndex];
            if (!selected || selected.disabled || selected.hidden) {
                sizeSelect.value = firstVisible || sizeSelect.options[0].value;
            }
            if (calculated) showResult();
        }

        function showResult(){
            var total = calcTotal();
            if (resultPrice) resultPrice.textContent = formatPrice(total);
            if (resultBox) resultBox.classList.add('is-visible');
            calculated = true;
            if (resultBox) resultBox.scrollIntoView({behavior:'smooth', block:'nearest'});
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

        if (btnCalculate) {
            btnCalculate.addEventListener('click', function(){
                if (!form) return;
                if (!form.reportValidity()) return;
                showResult();
            });
        }

        if (form) {
            form.addEventListener('submit', function(e){
                if (!calculated) {
                    e.preventDefault();
                    if (form.reportValidity()) showResult();
                }
            });
        }

        if (typeSelect) typeSelect.addEventListener('change', syncSizes);
        if (sizeSelect) sizeSelect.addEventListener('change', function(){ if (calculated) showResult(); });
        [fromFloor, toFloor, fromElevator, toElevator].forEach(function(el){
            if (!el) return;
            el.addEventListener('input', function(){ if (calculated) showResult(); });
            el.addEventListener('change', function(){ if (calculated) showResult(); });
        });
        extras.forEach(function(cb){
            cb.addEventListener('change', function(){ if (calculated) showResult(); });
        });

        if (phoneInput) {
            phoneInput.addEventListener('input', function(){
                phoneInput.value = maskPhone(phoneInput.value);
            });
            if (phoneInput.value) phoneInput.value = maskPhone(phoneInput.value);
        }

        syncSizes();
    })();

    (function(){
        var navLinks = document.querySelectorAll('.navbar-bd .navbar-nav .nav-link');
        if (!navLinks.length) return;

        var lockUntil = 0;
        var ticking = false;
        var header = document.getElementById('siteHeader');

        function setActive(link){
            navLinks.forEach(function(l){ l.classList.toggle('active', l === link); });
        }

        function getOffset(){
            return (header ? header.offsetHeight : 120) + 8;
        }

        function updateActiveOnScroll(){
            if (Date.now() < lockUntil) return;
            var offset = getOffset();
            var current = sections[0];
            for (var i = 0; i < sections.length; i++) {
                if (sections[i].getBoundingClientRect().top - offset <= 0) {
                    current = sections[i];
                }
            }
            var activeLink = document.querySelector('.navbar-bd .navbar-nav .nav-link[href="#' + current.id + '"]');
            setActive(activeLink);
        }

        function onScroll(){
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function(){
                updateActiveOnScroll();
                ticking = false;
            });
        }

        navLinks.forEach(function(link){
            link.addEventListener('click', function(){
                setActive(link);
                lockUntil = Date.now() + 900;
                var collapse = document.getElementById('mainNav');
                if (collapse && collapse.classList.contains('show') && window.bootstrap) {
                    bootstrap.Collapse.getOrCreateInstance(collapse).hide();
                }
            });
        });

        var sections = Array.from(navLinks).map(function(link){
            var id = link.getAttribute('href');
            return id && id.charAt(0) === '#' ? document.querySelector(id) : null;
        }).filter(Boolean);

        if (!sections.length) return;

        window.addEventListener('scroll', onScroll, {passive: true});
        updateActiveOnScroll();
    })();
</script>
</body>
</html>
