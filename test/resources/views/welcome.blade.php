<?php
$products =
    [
        [
            "img" => "https://avatars.mds.yandex.net/i?id=e3a481bd510d52516fd217bcfe6a75d3_l-10467522-images-thumbs&n=13",
            "title" => "Смартфон Xiaomi Poco M4",
            "price" => "489.00 byn",
            "rating" => 4
        ],
        [
            "img" => "https://mobistore.by/files/products/16/xiaomi-redmi-pad-se-6128gb-pr39513_7.jpg.400x400.webp",
            "title" => "Xiaomi Redmi Pad SE",
            "price" => "530.00 byn",
            "rating" => 5
        ],
        [
            "img" => "https://i-gadget.by/image/cache/catalog/tovary/iphone/iphone14/promax/iphone-14-pro-deeppurple-468x468.webp",
            "title" => "iPhone 14 Pro Max",
            "price" => "5 999.00 byn",
            "rating" => 5
        ],
        [
            "img" => "https://mobistore.by/files/products/16/samsung-galaxy-tab-s10-fe-5g-8128gb-pr44895.jpg.400x400.webp",
            "title" => "Samsung Galaxy Tab S10 FE+",
            "price" => "2010.00 byn",
            "rating" => 5
        ],
        [
            "img" => "https://50a8240a-a6bd-42d3-9e80-bfa0f0779480.selstorage.ru/media/product/66009/176573SHRTZVJUCKFtJSNPwuDr.png/base",
            "title" => "Samsung Galaxy A54",
            "price" => "799.00 byn",
            "rating" => 4
        ],
        [
            "img" => "https://mobistore.by/files/products///nothing-headphone-1-pr45005.jpg.400x400.webp",
            "title" => "Nothing Headphone 1",
            "price" => "1090.00 byn",
            "rating" => 5
        ],
        [
            "img" => "https://avatars.mds.yandex.net/i?id=d17482ad6ee9f415c1700f5f14ca631c_l-5232501-images-thumbs&n=13",
            "title" => "Samsung Galaxy S23",
            "price" => "899.00 byn",
            "rating" => 4
        ],
        [
            "img" => "https://mobistore.by/files/products/37/xiaomi-redmi-buds-6-lite-pr44145_11.jpg.400x400.webp",
            "title" => "Xiaomi Redmi Buds 6 Lite",
            "price" => "91.00.00 byn",
            "rating" => 5
        ],
        [
            "img" => "https://mobistore.by/files/products/43/apple-macbook-air-13-m4-2025-16256gb-pr44835.jpg.400x400.webp",
            "title" => "Apple MacBook Air 13 M4 2025",
            "price" => "3150.00 byn",
            "rating" => 5
        ]
    ];
?>
    <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>TechnoLab</title>
    <link rel="stylesheet" href="{{ asset('StyleT.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
</head>
<body>

<div class="top-bar">
    <div class="container">
        <a href="#">О компании</a>
        <a href="#">Вопрос-ответ</a>
        <a href="#">Новости</a>
        <div class="top-right">
            <a href="#">Вход</a> | <a href="#">Регистрация</a>
        </div>
    </div>
</div>

<header>
    <div class="container header-content">
        <div class="logo">TECHNOLAB</div>
        <nav>
            <ul>
                <li><a href="#">Ноутбуки</a></li>
                <li><a href="#">Планшеты</a></li>
                <li><a href="#">Смартфоны</a></li>
                <li><a href="#">Наушники</a></li>
                <li><a href="#">Техника</a></li>
                <li><a href="#">Аксессуары</a></li>
            </ul>
        </nav>

        <!-- Поиск -->
        <div class="search-bar">
            <form action="" method="get">
                <input type="text" name="q" placeholder="🔍 Поиск..." required>
            </form>
        </div>

        <!-- Избранное + корзина -->
        <div class="user-actions">
            <div class="favorites">
                <span class="fav-icon">❤️</span>
                <span class="fav-count">0</span>
            </div>
            <div class="cart">
                <span class="cart-icon">🛒</span>
                <span class="cart-total">0.00 byn</span>
            </div>
        </div>
    </div>
</header>


<section class="banner">
    <div class="container">
        <h1>Добро пожаловать на наш сайт!</h1>
        <p>Здесь вы найдёте всё самое лучшее по отличной цене</p>
    </div>
</section>

<section class="features">
    <div class="container features-grid">
        <div class="feature">
            <span class="icon">⭐</span>
            <h3>Лучшее в своём деле</h3>
            <p>Мы предлагаем только проверенные товары высокого качества.</p>
        </div>
        <div class="feature">
            <span class="icon">✔</span>
            <h3>Проверка качества</h3>
            <p>Каждый товар проходит строгий контроль перед продажей.</p>
        </div>
        <div class="feature">
            <span class="icon">⚡</span>
            <h3>Быстрая доставка</h3>
            <p>Доставляем заказы максимально быстро и удобно для вас.</p>
        </div>
        <div class="feature">
            <span class="icon">💬</span>
            <h3>Поддержка 24/7</h3>
            <p>Наша команда готова помочь вам в любое время.</p>
        </div>
    </div>
</section>

<section class="categories">
    <div class="container">
        <h2 class="section-title">Категории</h2>
        <div class="owl-carousel categories-carousel">
            <div class="category">
                <img src="https://wallpapers.com/images/hd/laptop-background-h172tyh4hpmyu82t.jpg" alt="Ноутбуки">
                <h3>Ноутбуки</h3>
                <a href="#" class="btn">Перейти в каталог</a>
            </div>
            <div class="category">
                <img src="https://avatars.mds.yandex.net/i?id=9742941727a47ce121fe292885824a7568498887-5330491-images-thumbs&n=13" alt="Планшеты">
                <h3>Планшеты</h3>
                <a href="#" class="btn">Перейти в каталог</a>
            </div>
            <div class="category">
                <img src="https://avatars.mds.yandex.net/i?id=3f8f1f6e2c98ac2f7ca5d4340908c1e0fdc0f04d-5876089-images-thumbs&n=13" alt="Смартфоны">
                <h3>Смартфоны</h3>
                <a href="#" class="btn">Перейти в каталог</a>
            </div>
            <div class="category">
                <img src="https://wallpapershigh.com/wp-content/uploads/apple-watch-band-1.webp" alt="Смарт часы">
                <h3>Смарт часы</h3>
                <a href="#" class="btn">Перейти в каталог</a>
            </div>
            <div class="category">
                <img src="https://digital-discount.ru/wp-content/uploads/1/3/e/13e625b7c9b23cdbbcf4bae67cb9d6b8.jpeg" alt="Смарт часы">
                <h3>Наушники</h3>
                <a href="#" class="btn">Перейти в каталог</a>
            </div>
        </div>
    </div>
</section>

<!-- Слайдер товаров -->
<section class="products">
    <div class="container">
        <h2 class="section-title">Популярные товары</h2>
        <div class="owl-carousel products-carousel">
            <?php foreach($products as $p): ?>
            <div class="product-card">
                <img src="<?= $p['img'] ?>" alt="<?= $p['title'] ?>">
                <h3><?= $p['title'] ?></h3>
                <div class="price"><?= $p['price'] ?></div>
                <div class="rating"><?= str_repeat("★", $p['rating']) . str_repeat("☆", 5 - $p['rating']) ?></div>
                <a href="#" class="btn">Купить</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>&copy; <?= date("Y") ?> TECHNOLAB. Все права защищены.</p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    $(document).ready(function(){
        $(".categories-carousel").owlCarousel({
            loop:true,
            margin:15,
            nav:true,
            dots:false,
            autoplay:false,
            autoplayTimeout:4000,
            responsive:{
                0:{items:1},
                600:{items:2},
                1000:{items:3}
            }
        });

        $(".products-carousel").owlCarousel({
            loop:true,
            margin:15,
            nav:true,
            dots:false,
            autoplay:true,
            autoplayTimeout:3000,
            responsive:{
                0:{items:1},
                600:{items:2},
                1000:{items:4}
            }
        });
    });
</script>

</body>
</html>
