<?php
$cfg = require __DIR__ . '/config.php';
$c   = $cfg['contacts'];
$tel = htmlspecialchars($c['phone_raw']);
$siteTitle = 'AlipovART — Digital-агентство: бренд, сайты и рекламный трафик';
$siteDescription = 'Digital-агентство AlipovART: создаём уникальные бренды, выделяющиеся сайты и запускаем эффективный рекламный трафик для вашего бизнеса.';
$host = $_SERVER['HTTP_HOST'] ?? 'shishem1.beget.tech';
$siteUrl = 'https://' . $host;
$canonicalUrl = $siteUrl . '/';
$shareImage = $siteUrl . '/assets/img/alipovart-logo-dark-old.png';

/** Хелпер: карточка партнёра (логотип-картинка или текстовый чип) */
function partner_card($p) {
    $name = htmlspecialchars($p['name']);
    $logo = $p['logo'] ?? '';
    $exists = $logo && file_exists(__DIR__ . '/' . $logo);
    $dark   = !empty($p['dark']);   // логотип светлый на тёмном фоне → тёмная подложка
    echo '<div class="logo-chip" title="'.$name.'">';
    if ($exists) {
        $cls = 'logo-chip__img' . ($dark ? ' logo-chip__img--dark' : '');
        echo '<span class="'.$cls.'"><img src="'.htmlspecialchars($logo).'" alt="'.$name.'" loading="lazy"></span>';
        echo '<span class="logo-chip__name">'.$name.'</span>';
    } else {
        echo '<span class="logo-chip__txt">'.$name.'</span>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#050507">
<title><?=htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8')?></title>
<meta name="description" content="<?=htmlspecialchars($siteDescription, ENT_QUOTES, 'UTF-8')?>">
<link rel="canonical" href="<?=htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:locale" content="ru_RU">
<meta property="og:type" content="website">
<meta property="og:site_name" content="AlipovART">
<meta property="og:title" content="<?=htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:description" content="<?=htmlspecialchars($siteDescription, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:url" content="<?=htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:image" content="<?=htmlspecialchars($shareImage, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:image:secure_url" content="<?=htmlspecialchars($shareImage, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="938">
<meta property="og:image:height" content="301">
<meta property="og:image:alt" content="AlipovART">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?=htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8')?>">
<meta name="twitter:description" content="<?=htmlspecialchars($siteDescription, ENT_QUOTES, 'UTF-8')?>">
<meta name="twitter:image" content="<?=htmlspecialchars($shareImage, ENT_QUOTES, 'UTF-8')?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;600;800&family=Manrope:wght@400;500;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=36">
<link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
</head>
<body>

<!-- ===== Динамическая радужная подсветка фона ===== -->
<div class="ambient" aria-hidden="true">
    <div class="orb-wrapper">
        <span class="orb"></span>
    </div>
    <div class="grain"></div>
</div>

<!-- ===== Верхняя строчка (sticky, сопровождает по всему сайту) ===== -->
<header class="topbar" id="topbar">
    <div class="topbar__inner">
        <a href="#top" class="logo" aria-label="AlipovART — на главную">
            <img src="assets/img/alipovart-logo-dark.png" alt="AlipovART" class="logo__img">
            <span class="logo__wrap">
                <span class="logo__slogan">Превращаем идеи в бизнес</span>
            </span>
        </a>

        <nav class="topbar__contacts">
            <a class="cbtn cbtn--max" href="<?=htmlspecialchars($c['max'])?>" target="_blank" rel="noopener">
                <span class="cbtn__dot"></span>MAX
            </a>
            <a class="cbtn cbtn--tg" href="<?=htmlspecialchars($c['telegram'])?>" target="_blank" rel="noopener">
                <span class="cbtn__dot"></span>Telegram
            </a>
            <a class="cbtn cbtn--vk" href="<?=htmlspecialchars($c['vk'])?>" target="_blank" rel="noopener">
                <span class="cbtn__dot"></span>ВКонтакте
            </a>
            <a class="cbtn cbtn--phone" href="tel:<?=$tel?>">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.95.36 1.88.7 2.77a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.31-1.31a2 2 0 0 1 2.11-.45c.89.34 1.82.57 2.77.7A2 2 0 0 1 22 16.92Z"/></svg>
                <?=htmlspecialchars($c['phone_display'])?>
            </a>
        </nav>
    </div>
</header>

<main id="top">

    <!-- ====================== БЛОК 1 — HERO ====================== -->
    <section class="block hero reveal">
        <div class="hero__badge">Digital-агентство полного цикла</div>
        <h1 class="hero__title">
            Создай <span class="grad" data-text="уникальный Бренд">уникальный&nbsp;Бренд</span> и<br>
            запусти <span class="grad" data-text="рекламный трафик">рекламный&nbsp;трафик</span> с<br>
            <span class="nowrap">Digital-агентством&nbsp;<img src="assets/img/alipovart-logo-dark.png" alt="AlipovART" class="brand-logo"></span>
        </h1>
        <p class="hero__sub">Брендинг · Сайты · Реклама · Аналитика · ИИ-агенты</p>
        <div class="hero__cta">
            <a class="btn btn--dark" href="#contact">Бесплатный аудит маркетинга</a>
        </div>
        <div class="scroll-hint" aria-hidden="true"><span></span></div>
    </section>

    <!-- ====================== БЛОК 2 — О КОМАНДЕ ====================== -->
    <section class="block about reveal">
        <div class="card about__card">
            <div class="about__text">
                <div class="eyebrow">О нас</div>
                <h2 class="h2">
                    <img src="assets/img/alipovart-logo-dark.png" alt="AlipovART" class="brand-logo brand-logo--color"><br>
                    <span class="h2__after">
                        Digital-агентство<br>
                        с&nbsp;командой профессионалов
                    </span>
                </h2>
                <ul class="tags">
                    <li>Дизайнеры</li><li>Программисты</li><li>Веб-разработчики</li>
                    <li>Промт-Инженеры</li><li>Директологи</li><li>Авитологи</li>
                    <li>Фотографы</li><li>Видеографы</li>
                </ul>
            </div>
            <div class="about__photo">
                <div class="silhouette">
                    <img src="assets/img/avatar.png" alt="Алипов Артур — основатель агентства" style="width:100%;height:auto;">
                </div>
                <span class="about__glow"></span>
                <div class="founder">
                    <div class="founder__line"></div>
                    <div>
                        <div class="founder__role">Во главе агентства — основатель</div>
                        <div class="founder__name">Алипов&nbsp;Артур</div>
                        <div class="founder__desc">Серийный предприниматель<br>Бизнес-инженер<br>Лидер Х10&nbsp;Движение</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================== БЛОК — ФИРМЕННЫЙ СТИЛЬ ====================== -->
    <!-- ====================== БЛОК 3 — БРЕНДИНГ ====================== -->
    <section class="block reveal" id="branding">
        <div class="section-head">
            <h2 class="h2 center">Создаём <span class="grad" data-text="фирменный стиль">фирменный&nbsp;стиль</span><br>и формируем содержание</h2>
        </div>
        <div class="services-grid">

            <div class="svc">
                <h3 class="svc__title">Аналитика и стратегия</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Аудит текущего бренда</div>
                        <div class="flip-item__back">оценка узнаваемости, восприятия, лояльности, слабых и сильных сторон</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Разработка бренд‑стратегии</div>
                        <div class="flip-item__back">формулировка миссии, видения, ценностей бренда</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Формирование УТП</div>
                        <div class="flip-item__back">чёткое обоснование преимуществ для клиента</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 200 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

            <div class="svc">
                <h3 class="svc__title">Нейминг и вербальная айдентика</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Создание названия бренда</div>
                        <div class="flip-item__back">генерация вариантов, проверка на уникальность, анализ доменов и культурных рисков</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Разработка слогана</div>
                        <div class="flip-item__back">краткое запоминающееся сообщение, отражающее суть бренда</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Проработка ключевых сообщений</div>
                        <div class="flip-item__back">тезисы для разных сегментов аудитории</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 200 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

            <div class="svc">
                <h3 class="svc__title">Визуальная айдентика</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Дизайн логотипа</div>
                        <div class="flip-item__back">несколько концепций, доработка выбранного варианта</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Цветовая палитра</div>
                        <div class="flip-item__back">фирменные цвета, кодирование в HEX, RGB, CMYK</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Выбор шрифтов</div>
                        <div class="flip-item__back">пара для заголовков и основного текста</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Графические элементы</div>
                        <div class="flip-item__back">паттерны, иконки, иллюстрации, декор</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 500 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

            <div class="svc">
                <h3 class="svc__title">Дизайн носителей</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Упаковка продукта</div>
                        <div class="flip-item__back">этикетки, коробки, тубы, пакеты</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Полиграфия</div>
                        <div class="flip-item__back">визитки, буклеты, каталоги, плакаты</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Мерч и сувениры</div>
                        <div class="flip-item__back">футболки, кружки, ручки с логотипом</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Оформление точек продаж</div>
                        <div class="flip-item__back">вывески, баннеры, стенды, навигация</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 150 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

            <div class="svc">
                <h3 class="svc__title">Стратегические аспекты</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Бренд‑стратегия</div>
                        <div class="flip-item__back">пошаговый план: инструменты, метрики, цели на краткосрочную и долгосрочную перспективу</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Коммуникационная стратегия</div>
                        <div class="flip-item__back">каналы взаимодействия с ЦА и ключевые сообщения</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Стратегия продвижения</div>
                        <div class="flip-item__back">реклама, PR, контент‑ и event‑маркетинг</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 1 000 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

            <div class="svc">
                <h3 class="svc__title">Юридические аспекты</h3>
                <ul class="svc__list">
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Регистрация товарного знака</div>
                        <div class="flip-item__back">защита названия и логотипа от копирования</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Права на интеллектуальную собственность</div>
                        <div class="flip-item__back">защита уникальных разработок и дизайнов</div>
                    </div></li>
                    <li class="flip-item"><div class="flip-item__inner">
                        <div class="flip-item__front">Соблюдение отраслевых норм</div>
                        <div class="flip-item__back">соответствие продукта законодательным требованиям</div>
                    </div></li>
                </ul>
                <div class="svc__footer">
                    <div class="svc__price">от 60 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm">Заказать</a>
                </div>
            </div>

        </div>
    </section>

    <!-- ====================== БЛОК 4 — САЙТЫ ====================== -->
    <section class="block reveal" id="works">
        <div class="section-head">
            <h2 class="h2 center">Разрабатываем <span class="grad" data-text="продающие Сайты">продающие&nbsp;Сайты</span></h2>
        </div>
        <div class="web-grid">

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-1.svg" alt="Сайт-Визитка" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Сайт‑Визитка</h3>
                    <div class="wcard__desc">Сформирован смысловой слой, публикуется на конструкторе без проработки дизайна, на визитке только кнопки для связи, используется для теста ниши.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 40 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-2.svg" alt="Лендинг" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Лендинг</h3>
                    <div class="wcard__desc">Одностраничный сайт, сформирован смысловой слой, проработан дизайн, разработан на коде без сторонней рекламы конструкторов, форма обратной связи, чат поддержки.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 270 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-3.svg" alt="Корпоративный сайт" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Корпоративный сайт</h3>
                    <div class="wcard__desc">Многостраничный ресурс с полной информацией о компании, расширенная версия лендинга с полным ассортиментом товаров/услуг.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 350 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-4.svg" alt="Интернет-магазин" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Интернет‑магазин</h3>
                    <div class="wcard__desc">Полноценный торговый сайт с корзиной, личным кабинетом пользователя, оплатой и доставкой.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 800 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-5.svg" alt="SaaS-сервис" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Сервис с подпиской (SaaS)</h3>
                    <div class="wcard__desc">Онлайн‑инструмент, предоставляемый за регулярную плату, интеграция с другими сервисами.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 2 000 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

            <div class="wcard">
                <!-- <div class="wcard__img-wrap">
                    <img src="assets/img/works/work-6.svg" alt="Маркетплейс" class="wcard__img" loading="lazy">
                </div> -->
                <div class="wcard__body">
                    <h3 class="wcard__title">Агрегатор / Маркетплейс</h3>
                    <div class="wcard__desc">Торговая площадка с товарами/услугами от разных продавцов.</div>
                </div>
                <div class="wcard__footer">
                    <div class="wcard__price">от 10 000 000 р</div>
                    <a href="#contact" class="btn btn--primary btn--sm wcard__btn">Заказать</a>
                </div>
            </div>

        </div>
    </section>

    <!-- ====================== БЛОК 4 — РЕКЛАМА (светлый) ====================== -->
    <section class="block partners partners--light reveal">
        <div class="section-head">
            <div class="eyebrow eyebrow--dark">Эффективная реклама</div>
            <h2 class="h2 center dark">Запускаем эффективные рекламные кампании</h2>
            <p class="muted-dark center">В нашей команде сертифицированные специалисты:</p>
        </div>
        <div class="logo-grid">
            <?php foreach ($cfg['ads_partners'] as $p) partner_card($p); ?>
        </div>
    </section>

    <!-- ====================== БЛОК — ИИ-АГЕНТЫ ====================== -->
    <section class="block ai reveal">
        <div class="card ai__card">
            <div class="ai__glow" aria-hidden="true"></div>
            <div class="ai__inner">
                <div class="eyebrow">Искусственный интеллект</div>
                <h2 class="h2 center">Внедряем <span class="grad" data-text="ИИ-агентов">ИИ-агентов</span><br>
                    для обработки входящего трафика</h2>
                <p class="lead center">
                    Умные ассистенты мгновенно отвечают клиентам в мессенджерах
                    и на сайте, квалифицируют заявки и передают тёплых лидов
                    менеджерам — 24/7, без потерь и задержек.
                </p>
            </div>
        </div>
    </section>

    <!-- ====================== БЛОК — ИНТЕГРАЦИИ (светлый) ====================== -->
    <section class="block partners partners--light reveal">
        <div class="section-head">
            <div class="eyebrow eyebrow--dark">Интеграции и аналитика</div>
            <h2 class="h2 center dark">Интегрируем сервисы, системы оцифровки и&nbsp;контроля</h2>
            <p class="muted-dark center">Являемся официальными представителями следующих компаний:</p>
        </div>
        <div class="logo-grid">
            <?php foreach ($cfg['integrations'] as $p) partner_card($p); ?>
        </div>
    </section>

    <!-- ====================== БЛОК 6 — КОНТАКТ ====================== -->
    <section class="block contact reveal" id="contact">
        <div class="card contact__card">
            <div class="contact__glow" aria-hidden="true"></div>
            <div class="contact__inner">
            <h2 class="h2 center">
                Свяжитесь с&nbsp;нами<br>
                мы&nbsp;построим&nbsp;вашу<br>
                <span class="grad" data-text="Бизнес-Империю вместе">Бизнес-Империю вместе</span>
            </h2>
            <p class="lead center contact__lead">
                <span class="underline-grad">Записывайтесь на <b>бесплатный аудит и&nbsp;проектирование вашего маркетинга</b>.</span>
            </p>

            <div class="contact__channels">
                <a class="big-btn big-btn--max" href="<?=htmlspecialchars($c['max'])?>" target="_blank" rel="noopener">
                    <span class="big-btn__dot"></span>MAX
                </a>
                <a class="big-btn big-btn--tg" href="<?=htmlspecialchars($c['telegram'])?>" target="_blank" rel="noopener">
                    <span class="big-btn__dot"></span>Telegram
                </a>
                <a class="big-btn big-btn--vk" href="<?=htmlspecialchars($c['vk'])?>" target="_blank" rel="noopener">
                    <span class="big-btn__dot"></span>ВКонтакте
                </a>
                <a class="big-btn big-btn--phone" href="tel:<?=$tel?>">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.95.36 1.88.7 2.77a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.31-1.31a2 2 0 0 1 2.11-.45c.89.34 1.82.57 2.77.7A2 2 0 0 1 22 16.92Z"/></svg>
                    <?=htmlspecialchars($c['phone_display'])?>
                </a>
            </div>

            <form class="lead-form" id="leadForm" method="post" action="send.php" novalidate>
                <div class="lead-form__row">
                    <input type="text" name="name" placeholder="Ваше имя" required>
                    <input type="tel" name="phone" placeholder="Телефон" required>
                </div>
                <textarea name="message" rows="2" placeholder="Кратко о задаче (необязательно)"></textarea>
                <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">

                <label class="consent">
                    <input type="checkbox" name="consent" required>
                    <span>Я согласен на обработку персональных данных и принимаю
                        <a href="privacy.php" target="_blank">Политику конфиденциальности</a></span>
                </label>
                <button type="submit" class="btn btn--dark btn--full">Записаться на бесплатный аудит</button>
                <div class="form-note" id="formNote" role="status"></div>
            </form>
            </div><!-- /contact__inner -->
        </div>
    </section>
</main>

<!-- ====================== ФУТЕР ====================== -->
<footer class="footer">
    <div class="footer__inner">
        <div class="footer__brand">
            <img src="assets/img/alipovart-logo-dark.png" alt="AlipovART" class="footer__logo">
            <p>Сайт разработан Digital-агентством AlipovART</p>
        </div>
        <div class="footer__legal">
            <p><?=htmlspecialchars($cfg['legal']['org'])?> · <?=htmlspecialchars($cfg['legal']['inn'])?> · <?=htmlspecialchars($cfg['legal']['ogrn'])?></p>
            <p><a href="privacy.php">Политика обработки персональных данных</a></p>
            <p class="footer__small">Информация на сайте не является публичной офертой (ст. 437 ГК РФ).
                Все права защищены © <?=date('Y')?> AlipovART.</p>
        </div>
    </div>
</footer>

<!-- ====================== ВИДЕО-КРУЖОК (как на conversionway.ru) ====================== -->
<div class="video-bubble" id="videoBubble" aria-label="Видео-презентация">
    <button class="video-bubble__close" id="videoClose" aria-label="Свернуть видео">&times;</button>
    <div class="video-bubble__ring"></div>
    <video id="promoVideo"
           src="<?=htmlspecialchars($cfg['video']['src'])?>"
           muted loop playsinline preload="none"></video>
    <div class="video-bubble__fallback" id="videoFallback">
        <span>▶</span><small>Видео-<br>презентация</small>
    </div>
    <div class="video-bubble__label">Смотреть<br>о нас</div>
</div>

<!-- ====================== COOKIE ====================== -->
<div class="cookie" id="cookie">
    <span>Мы используем cookie для корректной работы сайта и аналитики.</span>
    <button id="cookieOk">Принять</button>
</div>

<script src="assets/js/main.js?v=1"></script>
</body>
</html>
