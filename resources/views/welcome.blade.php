@extends('navbar.model')
@section('content')
    
    <img src="{{ asset('img/pp.jpg') }}" class="background-video" />
    <section class="content">
        <h1>Voyagez dès Maintenant...</h1>
        <a href="#services" class="btn light"></a>

    </section>
    <h1 id="services">Nos Services</h1>
    <!-- les images en slide-->
    <div class="wrapper">
        <div class="cols">
            <!--<div class="col" ontouchstart="this.classList.toggle('hover');">
                <div class="container">
                    <div class="front" style="background-image: url(img/vol.jpeg)">
                        <div class="inner">
                            <p>RESERVATION</p>
                            <span>Faite votre reservation 24/24</span>
                        </div>
                    </div>
                    <div class="back">
                        <div class="inner">
                            <button class="monBouton"> <a href="{{ url('/reservation') }} ">Acceder</a></button>
                        </div>
                    </div>
                </div>
            </div>-->
            <div class="col" ontouchstart="this.classList.toggle('hover');">
                <div class="container">
                    <div class="front" style="background-image: url(img/billet.jpeg)">
                        <div class="inner">
                            <p>ACHAT DE BILLET</p>
                            <span>Achetez votre billet en ligne</span>
                        </div>
                    </div>
                    <div class="back">
                        <div class="inner">
                            <button class="monBouton"><a href="{{ url('/billet') }} ">Acceder</a></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col" ontouchstart="this.classList.toggle('hover');">
                <div class="container">
                    <div class="front" style="background-image: url(img/support.jpeg)">
                        <div class="inner">
                            <p>SUPPORT CLIENT</p>
                            <span>Un soucis ? Contactez notre service client</span>
                        </div>
                    </div>
                    <div class="back">
                        <div class="inner">
                            <button class="monBouton">Acceder</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- fin slide-->
    <section id="lieux">
        <div class="info">
            <h1>DESTINATIONS FAVORITE</h1>
        </div>
    </section>

    <section id="content">
        <!-- Cards -->
        <div class="card">
            <img class="card-img" src="{{ asset('img/pyramidde.jpg') }}" />
            <div class="title">
                <h2>LES PYRAMIDES d'EGYPTE</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal1">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>
            </div>
        </div>

        <div class="card">
            <img class="card-img" src="{{ asset('img/tour.jpg') }}" />
            <div class="title">
                <h2>LA TOUR EIFFEL</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal2">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>
            </div>
        </div>

        <div class="card">
            <img class="card-img" src="{{ asset('img/mahal.jpg') }}" />
            <div class="title">
                <h2>LE TAJ MAHAL</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal3">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>
            </div>
        </div>

        <div class="card">
            <img class="card-img" src="{{ asset('img/liberte.jpg') }}" />
            <div class="title">
                <h2>STATUT DE LA LIBERTE</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal4">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>
            </div>
        </div>

        <div class="card">
            <img class="card-img" src="{{ asset('img/ile.jpg') }}" />
            <div class="title">
                <h2>LES ILES CARAIBES</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal5">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>+-+
            </div>
        </div>

        <div class="card">
            <img class="card-img" src="{{ asset('img/christ.jpg') }}" />
            <div class="title">
                <h2>STATUT DU CHRIST REDEMPTEUR</h2>
            </div>
            <div class="more">
                <button class="modal-open" data-modal="modal6">
                    more<ion-icon class="open-icon" name="open-outline" aria-hidden="true"></ion-icon>
                </button>
            </div>
        </div>

        <!-- Modals -->
        <div class="modal" id="modal1">
            <div class="modal-content">
                <div class="modal-header">
                    LES PYRAMIDES d'EGYPTE<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body modal-one">
                    <img src="{{ asset('img/pyramidde.jpg') }}" alt="" />
                    <ul>
                        <li>
                            GPS : 29°58'44" Nord / 31° 08'02" Est
                            Situation : Le Caire, Egypte
                        </li>
                        <li>
                            Les pyramides d'Égypte sont des monuments de pierre construits par l'Égypte antique, qui
                            étaient utilisés, du moins pour les plus importants, comme tombeaux.
                            Leur forme est plus ou moins proche d'une pyramide géométrique.
                            Elles comportent une ou plusieurs chambres internes reliées par des couloirs.
                            Ce type de construction est caractéristique de l'Ancien Empire, mais quelques pyramides sont
                            plus tardives.


                        </li>
                        <li>
                            la pyramide de Khéops, fait partie des Sept Merveilles du monde antique et est classée au
                            patrimoine mondial de l'humanité.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>

        <div class="modal" id="modal2">
            <div class="modal-content">
                <div class="modal-header">
                    LA TOUR EIFFEL<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('img/tour.jpg') }}" alt="" />
                    <ul>
                        <li>
                            La tour Eiffel [tuʁɛfɛl] Écouter est une tour de fer puddlé de 330 m3 de hauteur (avec
                            antennes) située à Paris, à l’extrémité nord-ouest du parc du Champ-de-Mars en bordure de la
                            Seine dans le 7e arrondissement.
                            Son adresse officielle est 5, avenue Anatole-France.
                        </li>
                        <li>
                            Une galerie circulaire fait le tour du premier étage et permet d'embrasser une vue à 360°
                            sur Paris.
                            Cette galerie est ponctuée de plusieurs tables d'orientation et longues-vues permettant
                            d'observer les monuments parisiens.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>

        <div class="modal" id="modal3">
            <div class="modal-content">
                <div class="modal-header">
                    LE TAJ MAHAL<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('img/mahal.jpg') }}" alt="" />
                    <ul>
                        <li>
                            Le bâtiment se trouve dans la ville d’Agra, dans l’Uttar Pradesh.
                            Il est largement considéré comme l’un des plus beaux bâtiments du monde.
                            C’est l’une des plus grandes attractions touristiques de l’Inde.
                        </li>
                        <li>
                            Le Taj Mahal est un édifice religieux islamique, une mosquée et un tombeau en Inde.
                            Il a été construit au 17ème siècle par l’empereur moghol Shah Jahan en mémoire de sa femme,
                            Mumtaz Mahal.
                            Son architecte en chef était Ustad Ahmed Lahauri.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>

        <div class="modal" id="modal4">
            <div class="modal-content">
                <div class="modal-header">
                    STATUT DE LA LIBERTE<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('img/liberte.jpg') }}" alt="" />
                    <ul>
                        <li>
                            La statue de la Liberté, officiellement connue sous le nom de La Liberté éclairant le monde,
                            est l’un des monuments les plus célèbres des États-Unis.
                            Elle est située à New York, sur Liberty Island, au sud de Manhattan, à l’embouchure du
                            fleuve Hudson et à proximité d’Ellis Island.

                        </li>
                        <li>
                            La statue de la Liberté, en plus d'être un monument très important de la ville de New York,
                            est devenue l'un des symboles des États-Unis et représente
                            de manière plus générale la liberté et l'émancipation vis-à-vis de l'oppression.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>

        <div class="modal" id="modal5">
            <div class="modal-content">
                <div class="modal-header">
                    LES ILES CARAIBES<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('img/ile.jpg') }}" alt="" />
                    <ul>
                        <li>
                            Située en grande partie sur la plaque des Caraïbes,
                            la région compte plus de 700 îles, îlots, récifs et cayes.
                        </li>
                        <li>
                            Les voyages d'île en île dans les Caraïbes sont l'occasion de découvrir une variété d'îles
                            uniques,
                            chacune offrant son propre mélange distinctif de beauté naturelle, de culture et d'aventure.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>

        <div class="modal" id="modal6">
            <div class="modal-content">
                <div class="modal-header">
                    STATUT DU CHRIST REDEMPTEUR<button class="modal-close">
                        <ion-icon class="close-icon" name="close-outline">Close</ion-icon>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('img/christ.jpg') }}" alt="" />
                    <ul>
                        <li>
                            Le Christ Rédempteur (en portugais : o Cristo Redentor) est une statue monumentale du
                            Christ,
                            dominant la ville de Rio de Janeiro au Brésil, du haut du mont Corcovado.
                        </li>
                        <li>
                            La vue qu'offre le site exerça une fascination sur les premiers colons portugais,
                            qui le baptisèrent mont Pináculo da Tentação (Pinacle de la Tentation) au xvie siècle,
                            avant de le rebaptiser Corcovado (« Bossu » en portugais) un siècle plus tard.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button class="button close-btn modal-close">Close</button>
                </div>
            </div>
        </div>
    </section>
@endsection
