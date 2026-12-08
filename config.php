<?php
/**
 * ===========================================================================
 *  AlipovART — конфигурация сайта
 * ---------------------------------------------------------------------------
 *  Здесь вы можете БЕЗ программиста менять контакты, добавлять/убирать
 *  партнёров, сертификации и интеграции, а также работы в галерее.
 *
 *  Чтобы ДОБАВИТЬ нового партнёра — просто допишите строку в нужный массив
 *  по образцу. 'logo' — путь к картинке (png/svg) в assets/img/partners/.
 *  Если картинки нет — будет аккуратный текстовый логотип-чип.
 *  Если логотип СВЕТЛЫЙ (для тёмного фона) — добавьте 'dark' => true,
 *  тогда он покажется на тёмной подложке (как у amoCRM).
 * ===========================================================================
 */

return [

    // --- Контакты (используются по всему сайту) -------------------------
    'contacts' => [
        'phone_display' => '+7 999 788 59 99',
        'phone_raw'     => '+79997885999',
        'email'         => '2847467@list.ru',            // ← почта для заявок
        'telegram'      => 'https://t.me/alipovart',     // ← ваша ссылка ТГ
        'vk'            => 'https://vk.com/alipovart',    // ← ваша ссылка ВК
        'max'           => 'https://max.ru/alipovart',    // ← ваша ссылка МАКС
    ],

    // --- Уведомления о новых заявках ------------------------------------
    // VK работает через токен сообщества с правами messages.
    // peer_id:
    //   - личный диалог: ID пользователя VK
    //   - беседа: 2000000000 + ID беседы
    'notifications' => [
        'email' => [
            'enabled' => true,
        ],
        'vk' => [
            'enabled'      => false,
            'access_token' => '',
            'peer_id'      => 2000000091,
            'api_version'  => '5.199',
        ],
    ],

    // --- Реквизиты для футера (по закону РФ) ----------------------------
    'legal' => [
        'org'  => 'ИП Алипов Артур Олегович',
        'inn'  => 'ИНН 482417599801',
        'ogrn' => 'ОГРНИП 321547600154192',
    ],

    // --- БЛОК 4: Сертифицированные специалисты / реклама ----------------
    //  Чтобы добавить партнёра — добавьте элемент массива.
    'ads_partners' => [
        ['name' => 'Яндекс Директ', 'logo' => 'assets/img/partners/yandex-direct.svg'],
        ['name' => 'SEO',           'logo' => 'assets/img/partners/seo.svg'],
        ['name' => 'ВКонтакте Ads', 'logo' => 'assets/img/partners/vk-ads.svg'],
        ['name' => 'Telegram Ads',  'logo' => 'assets/img/partners/tg-ads.svg'],
        ['name' => 'Авито',         'logo' => 'assets/img/partners/avito.svg'],
        ['name' => 'Юла',           'logo' => 'assets/img/partners/yula.svg'],
        ['name' => 'Яндекс Бизнес', 'logo' => 'assets/img/partners/yandex-business.svg'],
        ['name' => '2ГИС',          'logo' => 'assets/img/partners/2gis.svg'],
        // ['name' => 'Новый партнёр', 'logo' => 'assets/img/partners/new.svg'],
    ],

    // --- БЛОК 5: Интеграции / официальные представители ----------------
    'integrations' => [
        ['name' => 'Битрикс24',          'logo' => 'assets/img/partners/bitrix.svg'],
        ['name' => 'amoCRM',             'logo' => 'assets/img/partners/amocrm.png'],
        ['name' => 'Колтрекинг Билайн',  'logo' => 'assets/img/partners/beeline.svg'],
        ['name' => 'Яндекс Метрика',     'logo' => 'assets/img/partners/yandex-metrika.svg'],
        // ['name' => 'Новая интеграция', 'logo' => 'assets/img/partners/new.svg'],
    ],

    // --- БЛОК: Галерея сайтов -----------------------------------------
    //  'img' — скриншот сайта (1200x900 рекомендуется), 'url' — ссылка.
    'works' => [
        ['title' => 'Премиальный лендинг',   'tag' => 'Веб-дизайн',  'img' => 'assets/img/works/work-1.svg', 'url' => '#'],
        ['title' => 'Интернет-магазин',      'tag' => 'E-commerce',  'img' => 'assets/img/works/work-2.svg', 'url' => '#'],
        ['title' => 'Корпоративный сайт',    'tag' => 'Брендинг',    'img' => 'assets/img/works/work-3.svg', 'url' => '#'],
        ['title' => 'Сайт-визитка',          'tag' => 'Лендинг',     'img' => 'assets/img/works/work-4.svg', 'url' => '#'],
        ['title' => 'Промо-сайт продукта',   'tag' => 'Промо',       'img' => 'assets/img/works/work-5.svg', 'url' => '#'],
        ['title' => 'Сервисная платформа',   'tag' => 'Web App',     'img' => 'assets/img/works/work-6.svg', 'url' => '#'],
    ],

    // --- БЛОК: Галерея фирменного стиля -------------------------------
    //  Скриншоты брендбуков / лого / айдентики. Замените на свои работы.
    'branding' => [
        ['title' => 'Логотип и знак',        'tag' => 'Айдентика',   'img' => 'assets/img/works/brand-1.svg', 'url' => '#'],
        ['title' => 'Фирменные цвета',       'tag' => 'Брендбук',    'img' => 'assets/img/works/brand-2.svg', 'url' => '#'],
        ['title' => 'Упаковка и носители',   'tag' => 'Брендинг',    'img' => 'assets/img/works/brand-3.svg', 'url' => '#'],
        ['title' => 'Контент и визуал',      'tag' => 'Контент',     'img' => 'assets/img/works/brand-4.svg', 'url' => '#'],
        ['title' => 'Гайдлайны бренда',      'tag' => 'Guidelines',  'img' => 'assets/img/works/brand-5.svg', 'url' => '#'],
        ['title' => 'Соцсети и SMM',         'tag' => 'Дизайн',      'img' => 'assets/img/works/brand-6.svg', 'url' => '#'],
    ],

    // --- Видео-кружок (как на conversionway.ru) ------------------------
    //  Положите ваше видео в assets/video/promo.mp4 (вертикальное лучше).
    'video' => [
        'src'    => 'assets/video/promo.mp4',
        'poster' => 'assets/img/video-poster.svg',
    ],
];
