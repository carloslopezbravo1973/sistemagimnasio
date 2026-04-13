<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            @import url("https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap");

            :root {
                --primary-color: #2887ff;
                --primary-color-dark: #2476da;
                --text-dark: #0a0a0a;
                --text-light: #737373;
                --extra-light: #f3f4f6;
                --white: #ffffff;
                --max-width: 1200px;
                --bs-warning: #FFA15C;
            }

            * {
                padding: 0;
                margin: 0;
                box-sizing: border-box;
            }

            html,
            body {
                scroll-behavior: smooth;
            }

            a {
                text-decoration: none;
                transition: 0.3s;
            }

            ul {
                list-style: none;
            }

            img {
                display: flex;
                width: 100%;
            }

            .logo {
                font-size: 1.75rem;
                font-weight: 800;
                color: #FFA15C;
            }

            .section__container {
                max-width: var(--max-width);
                margin: auto;
                padding: 5rem 1rem;
            }

            .section__mapa {
                max-width: var(--max-width);
                margin: auto;
                padding: 5rem 1rem;
            }

            .prueba {
                background: linear-gradient(to top, rgba(0, 0, 0, 0.6)50%, rgba(0, 0, 0, 0.6)50%);
            }

            .mapa {
                background: linear-gradient(to top, rgba(0, 0, 0, 0.6)50%, rgba(0, 0, 0, 0.6)50%);
                margin-bottom: 5rem;
            }

            .destination__container :is(.section__header, .section__description) {
                text-align: left;
                margin-inline-start: unset;
            }

            .section__header {
                margin-bottom: 5px;
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--text-light);
                text-align: center;
            }

            .section__description {
                max-width: 600px;
                margin-inline: auto;
                color: var(--text-light);
                text-align: center;
            }

            .destination__grid {
                margin-top: 4rem;
                display: grid;
                gap: 2rem 1rem;
            }

            .destination__card img {
                border-top-left-radius: 1rem;
                border-top-right-radius: 1rem;
                box-shadow: 5px 5px 20px rgba(0, 0, 0, 0.2);
                width: 100%; 
                height: 350px;
                object-fit: cover;
                cursor: pointer;
            }

            .destination__card__details {
                padding: 1rem;
                border: 1px solid var(--text-light);
                border-top: none;
                border-bottom-left-radius: 1rem;
                border-bottom-right-radius: 1rem;
                background-color: #000;
                cursor: pointer;
            }

            .destination__card__details h4 {
                margin-bottom: 1rem;
                font-size: 1.2rem;
                font-weight: 800;
                columns: var(--text-dark);
                color: var(--text-light);
                text-align: center;
            }

            .destination__card__details p {
                columns: var(--text-dark);
                font-weight: 500;
                color: var(--text-light);
                text-align: center;
            }

            .destination__ratings {
                padding: 5px 10px;
                font-size: 0.9rem;
                white-space: nowrap;
                color: #000;
                background-color: var(--bs-warning);
                border-radius: 1rem;
                transition: 0.3s;
            }

            .destination__card:hover .destination__ratings {
                background-color: var(--bs-warning);
            }

            .destination__card p {
                color: var(--text-light);
            }

            .btn {
                padding: 0.75rem 1.5rem;
                outline: none;
                border: none;
                font-size: 1rem;
                white-space: nowrap;
                color: #0a0a0a;
                background-color: #FFA15C;
                border-radius: 5rem;
                transition: 0.3s;
                cursor: pointer;
                font-weight: bold;
            }

            body {
                font-family: "DM Sans", sans-serif;
                background-image: linear-gradient(to top, rgba(0, 0, 0, 0.6)50%, rgba(0, 0, 0, 0.6)50%), url(../public/image/prueba4.jpg);
                background-size: cover;
                background-attachment: fixed;
                background-repeat: no-repeat;
                background-position: center;
            }

            nav {
                position: fixed;
                isolation: isolate;
                top: 0;
                width: 100%;
                z-index: 9;
                background-color: #000;
            }

            .nav__header {
                padding: 1rem;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                background-color: #000;
            }

            .nav_logo .logo {
                font-size: 1.5rem;
                color: #FFA15C;
            }

            .nav__btns {
                flex: 1;
                display: flex;
                justify-content: flex-end;
            }

            .nav__menu__btn {
                font-size: 1.5rem;
                color: #ffffff;
                cursor: pointer;
            }

            .nav__links {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                padding: 2rem;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: 2rem;
                background-color: #000;
                transition: transform 0.5s;
                z-index: -1;
            }

            .nav__links a {
                font-weight: 600;
                color: #737373;
                white-space: nowrap;
            }

            .nav__links a.active {
                color: #FFA15C;
            }

            .nav__links a:hover {
                color: #FFA15C;
            }

            .nav__links.open {
                transform: translateY(100%);
            }

            .nav__btns {
                display: none;
            }

            header {
                margin-top: 5rem;
                padding-inline: 1rem;
                position: relative;
                isolation: isolate;
                overflow: hidden;
            }

            header::before {
                position: absolute;
                content: "";
                height: 100%;
                width: calc(100% - 2rem);
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;
                border-radius: 3rem;
                z-index: -1;
            }

            .header__container {
                display: grid;
            }

            .header__content {
                padding: 4rem 1rem;
            }

            .header__content p {
                margin-bottom: 5px;
                font-size: 1rem;
                font-weight: 600;
                color: #ffffff;
                text-align: center;
            }

            .header__content h1 {
                margin-bottom: 2rem;
                font-size: 4.5rem;
                font-weight: 600;
                color: #fff;
                line-height: 5.5rem;
                text-align: center;
            }

            .header__btns {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
            }

            .header__btns .btn {
                padding: 0.75rem 1.5rem;
            }

            .header__btns a {
                font-size: 1rem;
                color: #000;
                background-color: #FFA15C;
                border: none;
                border-radius: 5rem;
            }

            .header__btns a:hover {
                color: #000;
                background-color: #FFA15C;
            }

            .discover__grid {
                margin-top: 4rem;
                display: grid;
                gap: 2rem;
            }

            .discover__card {
                padding: 2rem 1rem;
                text-align: center;
                transition: 0.3s;
                border-radius: 1rem;
                background-color: #000;
            }

            .discover__card:hover {
                box-shadow: 5px 5px 20px rgba(0, 0, 0, 0.1);
                cursor: pointer;
            }

            .discover__card span {
                display: inline-block;
                margin-bottom: 1rem;
                padding: 10px 15px;
                font-size: 1.5rem;
                color: var(--bs-warning);
                background-color: rgba(40, 135, 255, 0.1);
                border-radius: 100%;
            }

            .discover__card h4 {
                max-width: 150px;
                margin-inline: auto;
                margin-bottom: 1rem;
                font-size: 1.2rem;
                font-weight: 700;
                color: var(--text-light);
            }

            .discover__card p {
                color: var(--text-light);
            }

            footer {
                background-color: #000;
            }

            .footer__container {
                display: grid;
                gap: 4rem 2rem;
            }

            .footer__col p {
                max-width: 300px;
                margin-block: 2rem;
                color: var(--text-light);
            }

            .footer__socials {
                display: flex;
                align-items: center;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .footer__socials a {
                display: inline-block;
                padding: 7px 10px;
                font-size: 1.25rem;
                color: var(--white);
                background-color: var(--primary-color);
                border-radius: 100%;
            }

            .footer__socials a:hover {
                background-color: var(--primary-color-dark);
            }

            .footer__col h4 {
                margin-bottom: 2rem;
                font-size: 1.2rem;
                font-weight: 600;
                color: var(--text-light);
            }

            .footer__links {
                display: grid;
                gap: 1rem;
            }

            .footer__links a {
                display: flex;
                align-items: center;
                gap: 10px;
                color: var(--text-light);
            }

            .footer__links a:hover {
                color: var(--bs-warning);
            }

            .footer__links a span {
                font-size: 1.25rem;
            }

            .footer__col form {
                display: grid;
                gap: 1rem;
            }

            .footer__col input {
                padding: 0.75rem;
                font-size: 1rem;
                color: var(--text-dark);
                background-color: var(--white);
                border: 1px solid var(--text-light);
                border-radius: 5px;
            }

            .footer__col input::placeholder {
                color: var(--text-light);
            }

            .footer__col .btn {
                border-radius: 5px;
            }

            .footer__bar {
                padding: 1rem;
                font-size: 0.9rem;
                color: var(--text-light);
                text-align: center;
            }

            @media (width > 540px) {
                .destination__grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                .footer__container {
                    grid-template-columns: repeat(2, 1fr);
                }

                .footer__col:last-child {
                    grid-area: 2/1/3/2;
                }

                .discover__grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media(width > 768px) {
                nav {
                    position: fixed;
                    padding: 2rem 8rem;
                    margin-inline: auto;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 2rem;
                }

                .nav__header {
                    flex: 1;
                    padding: 0;
                    background-color: #000;
                }

                .nav__links {
                    position: static;
                    width: fit-content;
                    padding: 0;
                    flex-direction: row;
                    background-color: transparent;
                    transform: none !important;
                }

                .nav__links a {
                    color: #737373;
                }

                .nav__links a:hover {
                    color: #FFA15C;
                }

                .nav__links li:last-child {
                    display: none;
                }

                .nav__menu__btn {
                    display: none;
                }

                .nav__btns {
                    flex: 1;
                    display: flex;
                    justify-content: flex-end;
                }

                .nav__btns .button {
                    padding: 75rem 2rem;
                    background-color: #0a0a0a;
                }

                .nav_logo .logo {
                    color: #FFA15C;
                }

                .header__container {
                    grid-template-columns:
                        minmax(0, 1fr) repeat(5, minmax(0, calc(var(--max-width)/ 5))) minmax(0, 1fr);
                }

                .header__content {
                    grid-column: 2/4;
                    padding-block: 8rem;
                }

                .header__content :is(p, h1) {
                    text-align: left;
                }

                .header__btns {
                    justify-content: flex-start;
                }

                .destination__grid {
                    grid-template-columns: repeat(3, 1fr);
                }

                .footer__container {
                    grid-template-columns: 2fr 1fr 1fr 1.5fr;
                }

                .footer__col:last-child {
                    grid-area: unset;
                }

                .discover__grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media (width > 1200px) {
                .header__content {
                    padding-inline: 1rem 0;
                }

                .destination__grid {
                    gap: 2rem;
                }
            }
        </style>
    @endif
</head>

<body>

    @if (Route::has('login'))
        <nav>
            <div class="nav__header">
                <div class="nav_logo">
                    <a href="" class="logo"><b>SIS-GIMNACIO</b></a>
                </div>
                <div class="nav__menu__btn" id="menu-btn">
                    <i class="ri-menu-line"></i>
                </div>
            </div>
            <ul class="nav__links" id="nav-links">
                <li><a href="#home" class="active">INICIO</a></li>
                <li><a href="#about">PROMOCIONES</a></li>
                <li><a href="#tour">NOSOTROS</a></li>
                <li><a href="#map">UBICACION</a></li>
                <li><a href="#contact">CONTACTOS</a></li>
                <li><a href="#">BOOK TRIP</a></li>
            </ul>
            <div class="nav__btns">
                <a href="{{ route('login') }}" class="btn"><b>INGRESAR</b></a>
            </div>
        </nav>
    @endif

    <header id="home">
        <div class="header__container">
            <div class="header__content">
                <p>UN GIMNACIO CON EXCELENCIA</p>
                <h1>ALITO - GYM</h1>
                <div class="header__btns">
                    <button class="btn">Explorar Soluciones</button>
                    <a href="{{ route('login') }}" class="btn"><i class="fas fa-play"></i>
                        INGRESAR</a>
                </div>
            </div>
        </div>
    </header>

    <div class="prueba">
        <section class="section__container destination__container" id="about">
            <h2 class="section__header">PROMOCIONES</h2>
            <p class="section__description">
                Descubre nuestras promociones exclusivas y aprovecha ofertas especiales en nuestros servicios. ¡No te pierdas la oportunidad de disfrutar de descuentos increíbles y beneficios únicos!
            </p>
            <div class="destination__grid">
                @php
                    $promociones = \App\Models\Promocion::with('tarifa', 'detallePromociones')->get();
                    $ajuste = \App\Models\Ajuste::first()
                @endphp
                @foreach ($promociones as $promocion)
                <div class="destination__card">
                    <img src="{{ asset('storage/promociones/' . $promocion->foto) }}" alt="destination" />
                    <div class="destination__card__details">
                        <div>
                            <h4>{{ $promocion->nombre ? $promocion->nombre : '-' }}</h4>
                            <p>PRECIO: {{ $ajuste->divisa . " " . $promocion->precio }}</p>
                            <p>FECHA: del
                            {{ $promocion->fecha_inicio ? \Carbon\Carbon::parse($promocion->fecha_inicio)->format('d-m-Y') : '-' }}
                            al {{ $promocion->fecha_final ? \Carbon\Carbon::parse($promocion->fecha_final)->format('d-m-Y') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>
        </section>
    </div>

    <section class="section__container discover__container" id="tour">
        <h2 class="section__header" style="color: #ddd;">
            Discover Peace, Culture, and Devotion with Our Temple Bus Travels
        </h2>
        <p class="section__description" style="color: #ddd;">
            Witness Stunning Landscapes from the Comfort of Your Bus Seat"
        </p>
        <div class="discover__grid">
            <div class="discover__card">
                <span><i class="fas fa-camera"></i></span>
                <h4>Your Road, Your Story</h4>
                <p>
                    Experience the freedom of travel with our comfortable and reliable
                    bus trips. Enjoy stunning views along the way while relaxing in
                    spacious seats. Whether it's a short trip or a long journey, our
                    buses ensure a smooth and enjoyable ride.
                </p>
            </div>
            <div class="discover__card">
                <span><i class="fas fa-shipping-fast"></i></span>
                <h4>Coastal Wonders</h4>
                <p>
                    Embark on a journey through the mesmerizing coastal wonders. Enjoy
                    the serene beauty of pristine beaches, stunning cliffs, and
                    breathtaking ocean views, all from the comfort of our bus. Let the
                    coastal breeze guide you to unforgettable destinations.
                </p>
            </div>
            <div class="discover__card">
                <span><i class="fas fa-car"></i></span>
                <h4>Historic Landmarks</h4>
                <p>
                    Explore the charm of historic landmarks on our specially curated bus
                    tours. Our comfortable buses will take you through iconic sites,
                    offering insights into their fascinating stories. Sit back, relax,
                    and immerse yourself in the rich history that each destination
                    holds.
                </p>
            </div>
        </div>
    </section>

    <div class="mapa">
        <section class="section__mapa" id="map">
            <center>
                <h2 class="logo" style=" margin-bottom: 2rem;"><b>NOS ENCUENTRAS </b><span style="color: #0d6efd;"><b>AQUI...</b></span></h2>
            </center>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3403.497253413124!2d-64.72948004963214!3d-21.525739783153682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9406480f155e1295%3A0x7076fae98b9b817c!2sDaniel%20Campos%201638%2C%20Tarija!5e0!3m2!1ses!2sbo!4v1684655127897!5m2!1ses!2sbo"
                width="100%" height="550" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </section>
    </div>

    <footer id="contact">
        <div class="section__container footer__container">
            <div class="footer__col">
                <div class="footer__logo">
                    <a href="#" class="logo"><b>SIS-GIMNACIO</b></a>
                </div>
                <p>
                    Explore the world with ease and excitement through our all-in-one
                    bus travel platform. Your journey begins here — where smooth
                    planning meets unforgettable road experiences.
                </p>
                <ul class="footer__socials">
                    <li>
                        <a href="#!"><i class="ri-facebook-fill"></i></a>
                    </li>
                    <li>
                        <a href="#!"><i class="ri-instagram-line"></i></a>
                    </li>
                    <li>
                        <a href="#!"><i class="ri-youtube-line"></i></a>
                    </li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>ENLACES</h4>
                <ul class="footer__links">
                    <li><a href="#">INICIO</a></li>
                    <li><a href="#">Bus</a></li>
                    <li><a href="#">Hotels</a></li>
                    <li><a href="#">Cruise</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>CONTACTOS</h4>
                <ul class="footer__links">
                    <li>
                        <a href="#">
                            <span><i class="ri-phone-fill"></i></span>+91 12345 67890
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span><i class="ri-record-mail-line"></i></span>
                            info@BusTraveller
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span><i class="ri-map-pin-2-fill"></i></span> Tarija, Bolivia
                        </a>
                    </li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>REGISTRATE</h4>
                <form action="#!">
                    <input type="text" placeholder="Enter your email" />
                    <button class="btn">REGISTRATE</button>
                </form>
            </div>
        </div>
        <div class="footer__bar">
            Copyright © 2025 Code Prashtt. All rights reserved.
            <p>
                Distributed by
                <a class="text-white" href="https://www.themewagon.com" target="_blank">ThemeWagon</a>
            </p>
        </div>
    </footer>



    <script src="https://unpkg.com/scrollreveal"></script>
    <script>
        const menuBtn = document.getElementById("menu-btn");
        const navLinks = document.getElementById("nav-links");
        const menuBtnIcon = menuBtn.querySelector("i");

        menuBtn.addEventListener("click", (e) => {
            navLinks.classList.toggle("open");

            const isopen = navLinks.classList.contains("open");
            menuBtnIcon.setAttribute("class", isopen ? "fas fa-times" : "fas fa-bars")
        });

        navLinks.addEventListener("click", (e) => {
            navLinks.classList.remove("open");
            menuBtnIcon.setAttribute("class", "fas fa-bars")
        });

        const scrollRevealOption = {
            origin: "bottom",
            distance: "50px",
            duration: 1000,
        };

        ScrollReveal().reveal(".header__content p", {
            ...scrollRevealOption,
            delay: 500,
        });

        ScrollReveal().reveal(".header__content h1", {
            ...scrollRevealOption,
            delay: 1000,
        });

        ScrollReveal().reveal(".header__btns", {
            ...scrollRevealOption,
            delay: 1500,
        });

        ScrollReveal().reveal(".destination__card", {
            ...scrollRevealOption,
            interval: 500,
        });

        ScrollReveal().reveal(".discover__card", {
            ...scrollRevealOption,
            interval: 500,
        });
    </script>

    <script>
        const navLink = document.querySelectorAll('.nav__links a');
        navLink.forEach(link => {
            link.addEventListener('click', function() {
                // 1. Remueve la clase 'active' de cualquier otro enlace
                navLink.forEach(l => l.classList.remove('active'));
                
                // 2. Agrega la clase 'active' al elemento clicado
                this.classList.add('active');
            });
        });
    </script>
</body>

</html>