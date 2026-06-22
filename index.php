<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$business = [
    'name' => 'Шиномонтаж',
    'title' => 'Шиномонтаж 24/7 на Андреевке, 42 в Зеленограде',
    'description' => 'Круглосуточный шиномонтаж в Зеленограде: переобувка, балансировка, ремонт проколов, правка дисков и хранение шин. Позвоните перед выездом: уточните загрузку и согласуйте стоимость до начала работ.',
    'phone' => '+7 (915) 418-76-19',
    'phone_href' => '+79154187619',
    'whatsapp' => 'https://wa.me/79154187619',
    'address' => 'Москва, Зеленоград, улица Андреевка, 42',
    'short_address' => 'ул. Андреевка, 42, Зеленоград',
    'map_url' => 'https://yandex.ru/maps/org/shinomontazh/12008911745/',
    'route_url' => 'https://yandex.ru/maps/-/CTE1qU9M',
    'rating' => '4,4',
    'rating_value' => '4.4',
    'rating_count' => '149',
    'review_count' => '85',
    'photo_count' => '11',
    'hours' => 'Круглосуточно, 24/7',
    'area' => 'рядом с Георгиевским шоссе',
    'lat' => 55.970141,
    'lng' => 37.147960,
];

$services = [
    [
        'title' => 'Переобуть машину к сезону',
        'price' => 'от [цена] ₽',
        'lead' => 'Снимем старый комплект, поставим сезонный, проверим давление и состояние колес перед выездом.',
        'for' => 'Когда пора менять резину, купили новый комплект или нужно успеть в период сезонных очередей.',
        'why' => 'Работаем 24/7: можно заехать до работы, после смены или поздно вечером, когда другие сервисы уже закрыты.',
    ],
    [
        'title' => 'Убрать вибрацию после замены колес',
        'price' => 'от [цена] ₽',
        'lead' => 'Проверим балансировку после переобувки, ремонта или удара, чтобы руль не бил на скорости.',
        'for' => 'Если машину трясет после замены шин, колесо попадало в яму или появилась вибрация на трассе.',
        'why' => 'Балансировка указана в карточке сервиса; в отзывах встречаются обращения после неудачных работ в других местах.',
    ],
    [
        'title' => 'Починить прокол или спускающее колесо',
        'price' => 'от [цена] ₽',
        'lead' => 'Найдем место утечки, проверим вентиль и посадку шины, предложим подходящий ремонт после осмотра.',
        'for' => 'Когда поймали саморез, колесо медленно спускает или нужно срочно доехать дальше ночью.',
        'why' => 'Перед работой проговариваем способ ремонта и стоимость, чтобы решение было понятным до старта.',
    ],
    [
        'title' => 'Проверить и выправить диск',
        'price' => 'от [цена] ₽',
        'lead' => 'Осмотрим диск после удара и скажем, можно ли его восстановить или лучше не рисковать.',
        'for' => 'После ямы, бордюра, заметной восьмерки, потери давления по борту или вибрации на скорости.',
        'why' => 'В отзывах отдельно упоминают правку дисков; проверку диска можно совместить с балансировкой.',
    ],
    [
        'title' => 'Устранить мелкую утечку воздуха',
        'price' => 'от [цена] ₽',
        'lead' => 'Проверим вентиль, ниппель, посадочное место и давление, чтобы понять, почему колесо теряет воздух.',
        'for' => 'Если датчик давления срабатывает снова, колесо подспускает после стоянки или приходится часто подкачивать.',
        'why' => 'Начинаем с причины, а не с лишних работ: после проверки называем, что действительно нужно сделать.',
    ],
    [
        'title' => 'Оставить шины на хранение',
        'price' => 'от [цена] ₽',
        'lead' => 'Можно не возить сезонный комплект домой после переобувки и забрать его к следующему сезону.',
        'for' => 'Если нет места на балконе или в гараже, а каждый сезон перевозить комплект в багажнике неудобно.',
        'why' => 'Хранение шин указано в особенностях организации; свободное место и условия лучше уточнить по телефону.',
    ],
];

$proofs = [
    ['number' => '24/7', 'label' => 'можно звонить ночью, в выходной или перед ранним выездом'],
    ['number' => '4,4', 'label' => 'клиенты высоко оценивают качество сервиса на Яндекс Картах'],
    ['number' => '149', 'label' => 'оценок помогают понять опыт других водителей'],
    ['number' => '85', 'label' => 'отзывов: удобно посмотреть живые ситуации перед поездкой'],
];

$reviews = [
    [
        'name' => 'winnniw',
        'date' => '11 февраля',
        'text' => 'Приезжал ночью около 2:00: проблему решили примерно за 10 минут, цену назвали до начала работы.',
    ],
    [
        'name' => 'LeoN',
        'date' => '6 января',
        'text' => 'Обращался на правку диска: мастер исправил диск, заменил вентиль и оставил хорошее впечатление.',
    ],
    [
        'name' => 'Sergo',
        'date' => '12 июня 2025',
        'text' => 'Пишет, что обращается сюда несколько лет и приезжает по вопросам шиномонтажа именно в этот сервис.',
    ],
    [
        'name' => 'Natalia Belikova',
        'date' => '12 июня',
        'text' => 'Отмечает удобное расположение рядом с домом, скорость работы и помощь мастера.',
    ],
    [
        'name' => 'Сергей Исайкин',
        'date' => '6 июня',
        'text' => 'Заезжал выровнять давление после простоя машины: работу сделали, дали полезные советы.',
    ],
    [
        'name' => 'Yang Крапивный',
        'date' => '10 декабря 2025',
        'text' => 'Положительно оценил уровень шиномонтажа, подход к работе и соответствие цены результату.',
    ],
    [
        'name' => 'Sergoga',
        'date' => '9 января',
        'text' => 'Отдельно отметил, что сервис выручил вечером в праздничные дни.',
    ],
    [
        'name' => 'Артем Фирсов',
        'date' => '12 ноября 2022',
        'text' => 'Несколько раз приезжал исправлять ошибки после другого шиномонтажа и остался доволен результатом.',
    ],
    [
        'name' => 'Stasdavido',
        'date' => '15 января 2025',
        'text' => 'Благодарит мастера за ночную помощь в сложной ситуации и рекомендует сервис.',
    ],
    [
        'name' => 'Сергей Ш.',
        'date' => '23 декабря 2023',
        'text' => 'После пробоя бокового корда помогли подобрать другую резину и выручили в дороге.',
    ],
];

$photos = [
    [
        'src' => './images/front.webp',
        'alt' => 'Фасад круглосуточного шиномонтажа на Андреевке, 42',
        'caption' => 'Въезд и вывеска шиномонтажа',
        'width' => 766,
        'height' => 1024,
    ],
    [
        'src' => './images/work-bay.webp',
        'alt' => 'Автомобиль в рабочей зоне шиномонтажа',
        'caption' => 'Рабочая зона у бокса',
        'width' => 768,
        'height' => 1024,
    ],
    [
        'src' => './images/balancer.webp',
        'alt' => 'Балансировочный станок в шиномонтаже',
        'caption' => 'Оборудование для балансировки',
        'width' => 768,
        'height' => 1024,
    ],
    [
        'src' => './images/panorama.webp',
        'alt' => 'Панорама рядом с шиномонтажом на карте',
        'caption' => 'Ориентир на местности',
        'width' => 500,
        'height' => 240,
    ],
];

$faqs = [
    [
        'question' => 'Можно приехать без записи?',
        'answer' => 'Да, но лучше сначала позвонить: мастер подскажет по загрузке и скажет, есть ли смысл ехать прямо сейчас.',
    ],
    [
        'question' => 'Работаете ночью или только днем?',
        'answer' => 'Карточка организации указывает круглосуточный график. Перед ночным выездом все равно лучше позвонить, чтобы мастер подтвердил, что примет машину.',
    ],
    [
        'question' => 'Почему на сайте нет точных цен?',
        'answer' => 'Стоимость зависит от радиуса, состояния колеса, типа повреждения и нужных работ. После осмотра мастер должен назвать вариант ремонта и цену до начала работы.',
    ],
    [
        'question' => 'Что делать, если колесо спускает, но прокола не видно?',
        'answer' => 'Позвоните и приезжайте на проверку. Причина может быть в вентиле, посадке шины, диске или небольшом проколе.',
    ],
    [
        'question' => 'Можно оплатить картой?',
        'answer' => 'Да, оплата картой указана в особенностях организации на Яндекс Картах.',
    ],
    [
        'question' => 'Есть хранение шин?',
        'answer' => 'Да, услуга указана в карточке. Свободное место и условия лучше уточнить по телефону перед переобувкой.',
    ],
];

$baseUrlOverride = getenv('SITE_BASE_URL');
$baseUrl = 'http://localhost/';
if (is_string($baseUrlOverride) && $baseUrlOverride !== '') {
    $baseUrl = rtrim($baseUrlOverride, '/') . '/';
} elseif (!empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $baseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . ($scriptDir === '' ? '/' : $scriptDir . '/');
}
$canonical = $baseUrl;

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'description' => $business['description'],
    'image' => array_map(static fn(array $photo): string => $baseUrl . ltrim($photo['src'], './'), $photos),
    'telephone' => $business['phone'],
    'url' => $canonical,
    'sameAs' => [$business['map_url']],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'улица Андреевка, 42',
        'addressLocality' => 'Зеленоград',
        'addressRegion' => 'Москва',
        'addressCountry' => 'RU',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => $business['lat'],
        'longitude' => $business['lng'],
    ],
    'openingHoursSpecification' => array_map(
        static fn(string $day): array => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $day,
            'opens' => '00:00',
            'closes' => '23:59',
        ],
        ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']
    ),
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['rating_value'],
        'ratingCount' => $business['rating_count'],
        'reviewCount' => $business['review_count'],
        'bestRating' => '5',
        'worstRating' => '1',
    ],
    'priceRange' => '₽₽',
    'areaServed' => ['Зеленоград', 'Андреевка'],
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($business['title']); ?></title>
    <meta name="description" content="<?= e($business['description']); ?>">
    <link rel="canonical" href="<?= e($canonical); ?>">
    <meta name="theme-color" content="#151515">
    <meta property="og:type" content="business.business">
    <meta property="og:title" content="<?= e($business['title']); ?>">
    <meta property="og:description" content="<?= e($business['description']); ?>">
    <meta property="og:url" content="<?= e($canonical); ?>">
    <meta property="og:image" content="<?= e($baseUrl . 'images/front.webp'); ?>">
    <meta property="og:locale" content="ru_RU">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="preload" href="./images/front.webp" as="image">
    <link rel="stylesheet" href="./css/styles.css">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?></script>
</head>
<body>
    <a class="skip-link" href="#services">Перейти к услугам</a>

    <main id="top">
        <section class="hero-shell" aria-label="Первый экран">
            <img class="hero-bg" src="<?= e($photos[1]['src']); ?>" width="<?= e((string) $photos[1]['width']); ?>" height="<?= e((string) $photos[1]['height']); ?>" alt="" aria-hidden="true">
            <div class="hero-overlay" aria-hidden="true"></div>

            <header class="site-header" aria-label="Главная навигация">
                <a class="brand" href="#top" aria-label="<?= e($business['name']); ?>">
                    <span class="brand-mark" aria-hidden="true">Ш</span>
                    <span>
                        <span class="brand-name"><?= e($business['name']); ?></span>
                        <span class="brand-meta">Зеленоград · 24/7</span>
                    </span>
                </a>
                <nav class="nav-links" aria-label="Разделы сайта">
                    <a href="#services">Услуги</a>
                    <a href="#photos">Фото</a>
                    <a href="#reviews">Отзывы</a>
                    <a href="#contacts">Как доехать</a>
                </nav>
                <div class="header-actions">
                    <a class="header-phone" href="tel:<?= e($business['phone_href']); ?>" aria-label="Позвонить <?= e($business['phone']); ?>">
                        <?= e($business['phone']); ?>
                    </a>
                    <a class="header-book" href="tel:<?= e($business['phone_href']); ?>" aria-label="Позвонить для записи <?= e($business['phone']); ?>">Записаться</a>
                </div>
            </header>

            <div class="hero-content">
                <p class="eyebrow"><?= e($business['hours']); ?> · <?= e($business['area']); ?></p>
                <h1>Шиномонтаж 24/7 <em>на Андреевке, 42</em></h1>
                <p class="hero-text">Спускает колесо, появилась вибрация или пора менять резину? Позвоните перед выездом: уточните загрузку, приезжайте на осмотр и согласуйте стоимость до начала работ.</p>
                <div class="hero-actions" aria-label="Контакты">
                    <a class="btn btn-primary" href="tel:<?= e($business['phone_href']); ?>" aria-label="Позвонить <?= e($business['phone']); ?>">Позвонить мастеру</a>
                    <a class="btn btn-secondary" href="<?= e($business['whatsapp']); ?>" target="_blank" rel="noopener">WhatsApp</a>
                </div>
                <div class="hero-stats" aria-label="Данные из Яндекс Карт">
                    <span><strong><?= e($business['rating']); ?></strong> рейтинг</span>
                    <span><strong><?= e($business['rating_count']); ?></strong> оценок</span>
                    <span><strong><?= e($business['review_count']); ?></strong> отзывов</span>
                </div>
            </div>

            <div class="hero-floating-card">
                <button class="promo-close" type="button" aria-label="Информационная карточка">×</button>
                <strong>Сначала смотрим колесо</strong>
                <span>После осмотра называем, что нужно сделать и сколько это будет стоить.</span>
                <a href="tel:<?= e($business['phone_href']); ?>">Позвонить мастеру</a>
            </div>

            <div class="hero-address">
                <span><?= e($business['short_address']); ?></span>
                <a href="<?= e($business['route_url']); ?>" target="_blank" rel="noopener">Построить маршрут</a>
            </div>
        </section>

        <section class="section services" id="services">
            <div class="container">
                <div class="section-heading section-heading-center">
                    <p class="eyebrow">Выберите свою ситуацию</p>
                    <h2>Что можно решить <em>в шиномонтаже</em></h2>
                    <p>Не нужно разбираться в терминах. Расскажите по телефону, что произошло с колесом, а на месте мастер проверит причину и согласует работу до старта.</p>
                </div>
                <div class="services-grid">
                    <?php foreach ($services as $index => $service): ?>
                        <details class="service-card service-card-<?= e((string) ($index + 1)); ?>" <?= $index === 0 ? 'open' : 'open'; ?>>
                            <summary>
                                <span class="service-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                                <span class="service-title"><?= e($service['title']); ?></span>
                                <span class="service-price"><?= e($service['price']); ?></span>
                            </summary>
                            <div class="service-body">
                                <p><?= e($service['lead']); ?></p>
                                <dl>
                                    <dt>В какой ситуации</dt>
                                    <dd><?= e($service['for']); ?></dd>
                                    <dt>Что это дает</dt>
                                    <dd><?= e($service['why']); ?></dd>
                                </dl>
                                <a class="service-call" href="tel:<?= e($business['phone_href']); ?>">Позвонить и уточнить</a>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section trust" id="trust">
            <div class="container trust-grid">
                <div class="trust-copy">
                    <p class="eyebrow">Как проходит обращение</p>
                    <h2>Сначала понятна причина и цена, <em>потом начинается работа</em></h2>
                    <p>Позвоните, коротко опишите ситуацию и приезжайте, если мастер готов принять. На месте колесо осматривают, объясняют вариант ремонта и согласуют стоимость.</p>
                </div>
                <div class="trust-list">
                    <?php foreach ($proofs as $proof): ?>
                        <article class="trust-card">
                            <strong><?= e($proof['number']); ?></strong>
                            <span><?= e($proof['label']); ?></span>
                        </article>
                    <?php endforeach; ?>
                    <article class="trust-card trust-card-red">
                        <strong>Карта</strong>
                        <span>Доступна удобная оплата банковской картой.</span>
                    </article>
                    <article class="trust-card trust-card-green">
                        <strong>Цена</strong>
                        <span>Чтобы узнать окончательную стоимость, нужно пройти осмотр. Цена будет озвучена до начала работ.</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="section photos" id="photos">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Фото перед поездкой</p>
                    <h2>Посмотрите место, <em>куда поедете</em></h2>
                    <p>На фото видно въезд, рабочую зону, оборудование и ориентир на местности. Проще понять, куда ехать и как выглядит сервис на месте.</p>
                </div>
                <div class="photo-grid">
                    <?php foreach ($photos as $index => $photo): ?>
                        <figure class="photo-item <?= $index === 0 ? 'photo-featured' : ''; ?>">
                            <img src="<?= e($photo['src']); ?>" width="<?= e((string) $photo['width']); ?>" height="<?= e((string) $photo['height']); ?>" alt="<?= e($photo['alt']); ?>" loading="<?= $index === 0 ? 'eager' : 'lazy'; ?>">
                            <figcaption><?= e($photo['caption']); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section reviews" id="reviews">
            <div class="container reviews-panel">
                <div class="reviews-copy">
                    <p class="eyebrow">Отзывы водителей</p>
                    <h2>В отзывах пишут про ночную помощь <em>и ремонт без записи</em></h2>
                    <p>Ниже — короткие карточки по позитивным отзывам из Яндекс Карт. Полные тексты можно открыть в карточке организации.</p>
                    <a class="btn btn-light" href="<?= e($business['map_url']); ?>reviews/" target="_blank" rel="noopener">Открыть отзывы в Яндекс Картах</a>
                </div>
                <div class="review-list" aria-label="Отзывы из Яндекс Карт">
                    <?php foreach ($reviews as $review): ?>
                        <article class="review-card">
                            <div class="review-meta">
                                <strong><?= e($review['name']); ?></strong>
                                <span><?= e($review['date']); ?></span>
                            </div>
                            <p><?= e($review['text']); ?></p>
                        </article>
                    <?php endforeach; ?>
                    <a class="reviews-more" href="<?= e($business['map_url']); ?>reviews/" target="_blank" rel="noopener">Читать больше</a>
                </div>
            </div>
        </section>

        <section class="section faq" id="faq">
            <div class="container">
                <div class="section-heading section-heading-center">
                    <p class="eyebrow">Перед звонком</p>
                    <h2>Что обычно уточняют <em>до приезда</em></h2>
                </div>
                <div class="faq-grid">
                    <?php foreach ($faqs as $faq): ?>
                        <details class="faq-item">
                            <summary><?= e($faq['question']); ?></summary>
                            <p><?= e($faq['answer']); ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section contacts" id="contacts">
            <div class="container contact-roadmap">
                <img src="<?= e($photos[3]['src']); ?>" width="<?= e((string) $photos[3]['width']); ?>" height="<?= e((string) $photos[3]['height']); ?>" alt="<?= e($photos[3]['alt']); ?>" loading="lazy">
                <div class="roadmap-overlay">
                    <article>
                        <span>Адрес</span>
                        <strong><?= e($business['short_address']); ?></strong>
                        <div class="roadmap-actions">
                            <button class="copy-address" type="button" data-copy="<?= e($business['short_address']); ?>">Скопировать адрес</button>
                            <a href="<?= e($business['route_url']); ?>" target="_blank" rel="noopener">Открыть на Яндекс Картах</a>
                        </div>
                    </article>
                    <article>
                        <span>График</span>
                        <strong><?= e($business['hours']); ?></strong>
                    </article>
                    <article>
                        <span>Ориентир</span>
                        <strong><?= e($business['area']); ?></strong>
                    </article>
                    <article>
                        <span>Контакт</span>
                        <strong><?= e($business['phone']); ?></strong>
                    </article>
                </div>
            </div>
            <div class="cta-band">
                <div class="container cta-band-inner">
                    <h2><em>Позвоните,</em> чтобы не ехать зря</h2>
                    <div class="contact-actions">
                        <a class="btn btn-dark" href="tel:<?= e($business['phone_href']); ?>" aria-label="Позвонить <?= e($business['phone']); ?>">Позвонить и уточнить</a>
                        <a class="btn btn-secondary" href="<?= e($business['whatsapp']); ?>" target="_blank" rel="noopener">WhatsApp</a>
                        <a class="route-link" href="<?= e($business['route_url']); ?>" target="_blank" rel="noopener">Открыть маршрут</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section request" id="request">
            <div class="container request-panel">
                <div class="request-copy">
                    <p class="eyebrow">Заявка на обратный звонок</p>
                    <h2>Оставьте номер, <em>если неудобно звонить</em></h2>
                    <p>Напишите, что случилось с колесом. Мастер увидит задачу, уточнит 2–3 детали и подскажет, когда можно подъехать.</p>
                    <a class="request-phone" href="tel:<?= e($business['phone_href']); ?>"><?= e($business['phone']); ?></a>
                </div>
                <form class="request-form" action="#" method="post" novalidate>
                    <label>
                        <span>Имя</span>
                        <input type="text" name="name" autocomplete="name" placeholder="Как к вам обращаться">
                    </label>
                    <label>
                        <span>Телефон</span>
                        <input type="tel" name="phone" autocomplete="tel" placeholder="+7 ___ ___-__-__" required>
                    </label>
                    <label>
                        <span>Что нужно сделать</span>
                        <textarea name="message" rows="4" placeholder="Например: спускает колесо, нужна переобувка или правка диска"></textarea>
                    </label>
                    <button class="btn btn-primary" type="submit">Отправить заявку</button>
                    <p class="form-note">Если вопрос срочный, лучше позвонить: шиномонтаж работает круглосуточно.</p>
                    <p class="form-status" aria-live="polite"></p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-top">
            <div>
                <p>Нужно решить вопрос с колесом сейчас?</p>
                <a class="btn btn-primary" href="tel:<?= e($business['phone_href']); ?>">Позвонить мастеру</a>
            </div>
            <nav class="footer-nav" aria-label="Навигация в подвале">
                <a href="#services">Услуги</a>
                <a href="#photos">Фото</a>
                <a href="#reviews">Отзывы</a>
                <a href="#contacts">Контакты</a>
            </nav>
            <address>
                <?= e($business['address']); ?><br>
                <a href="tel:<?= e($business['phone_href']); ?>"><?= e($business['phone']); ?></a>
            </address>
        </div>
        <div class="footer-word" aria-hidden="true">ШИНОМОНТАЖ</div>
        <div class="container footer-bottom">
            <span>© <?= date('Y'); ?> <?= e($business['name']); ?></span>
            <span>Перед запуском замените [цена] на актуальный прайс.</span>
        </div>
    </footer>

    <script src="./js/main.js" defer></script>
</body>
</html>
