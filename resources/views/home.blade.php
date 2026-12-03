<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover a better way to travel with Northline Rentals. Explore our fleet and request your next car rental.">
    <meta name="theme-color" content="#101a20">
    <title>Northline Rentals | Make room for the journey</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/car-rental.css') }}?v=15">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand brand" href="#home" aria-label="Northline Rentals home">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 40 40" fill="none">
                            <path d="M7 25.5h26l-2.7-8.2a3 3 0 0 0-2.9-2.1H12.6a3 3 0 0 0-2.9 2.1L7 25.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                            <path d="M7 25.5v4.2h4.2m21.8-4.2v4.2h-4.2M12 25.5h16M13 30h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="13" cy="25.5" r="1.5" fill="currentColor"/>
                            <circle cx="27" cy="25.5" r="1.5" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="brand-name">NORTHLINE<span>RENTALS</span></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="#fleet">Our fleet</a></li>
                        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                        <li class="nav-item ms-lg-3"><a class="btn btn-dark btn-nav" href="#reservation">Request a car <span aria-hidden="true">↗</span></a></li>
                        @guest
                            <li class="nav-item ms-lg-2"><a class="btn btn-outline-dark btn-admin-icon" href="{{ route('admin.login') }}" aria-label="Admin login" title="Admin login">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 4h5v16h-5M10 8l4 4-4 4M14 12H3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a></li>
                        @else
                            @if (auth()->user()->is_admin)
                                <li class="nav-item ms-lg-2"><a class="btn btn-outline-dark btn-admin-icon" href="{{ route('admin.vehicles.index') }}" aria-label="Admin dashboard" title="Admin dashboard">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13ZM8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                </a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">
        <section class="hero spa-view" id="home" role="region" aria-roledescription="carousel" aria-label="Northline Rentals highlights">
            <div class="hero-slide is-active" data-hero-slide role="group" aria-roledescription="slide" aria-label="Slide 1 of 2" aria-hidden="false">
                <div class="hero-background-slide hero-background-slide--car"></div>
                <div class="hero-shade"></div>
                <div class="container hero-content">
                    <div class="hero-copy">
                        <article>
                            <p class="eyebrow eyebrow-light"><span aria-hidden="true"></span> YOUR ROAD, YOUR RULES</p>
                            <h1>Make room<br>for the <em>journey.</em></h1>
                            <p class="hero-description">The right car changes everything. Find your perfect drive and let the good miles begin.</p>
                            <div class="hero-actions">
                                <a class="btn btn-accent" href="#reservation">Find your ride <span aria-hidden="true">↗</span></a>
                                <a class="hero-text-link" href="#fleet">Explore the fleet <span aria-hidden="true">↓</span></a>
                            </div>
                        </article>
                    </div>
                    <div class="hero-note">
                        <span class="note-rule"></span>
                        <span>GOOD CARS.<br>BETTER STORIES.</span>
                    </div>
                </div>
            </div>
            <div class="hero-slide" data-hero-slide role="group" aria-roledescription="slide" aria-label="Slide 2 of 2" aria-hidden="true">
                <div class="hero-background-slide hero-background-slide--welcome">
                    <video class="hero-background-video" data-hero-background-video loop muted playsinline preload="none">
                        <source src="https://videos.pexels.com/video-files/40612791/17351245_2560_1440_30fps.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="hero-shade"></div>
                <div class="container hero-content">
                    <div class="hero-copy">
                        <article class="hero-details-slide--welcome" aria-labelledby="hero-welcome-title">
                            <p class="eyebrow eyebrow-light"><span aria-hidden="true"></span> WELCOME TO NORTHLINE RENTALS</p>
                            <h2 id="hero-welcome-title">Your trusted partner for every journey.</h2>
                            <p>Northline Rentals brings you convenient and reliable vehicle rental solutions in Kaluaggala, Hanwella, Sri Lanka. From everyday travel and family adventures to business trips and special occasions, we offer a variety of vehicles to match your journey.</p>
                            <p>Our focus is on making vehicle rentals simple and comfortable, with friendly service, clear communication and a hassle-free reservation experience.</p>
                            <p class="hero-details-promise"><strong>Wherever life takes you, let Northline Rentals take you there.</strong></p>
                        </article>
                    </div>
                    <div class="hero-note">
                        <span class="note-rule"></span>
                        <span>GOOD CARS.<br>BETTER STORIES.</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="home-content" id="home-content">
            <section class="home-section home-services" id="home-services" aria-labelledby="home-services-title">
                <div class="container">
                    <div class="home-section-heading">
                        <div>
                            <p class="eyebrow">SERVICES AVAILABLE</p>
                            <h2 id="home-services-title">The right ride for <em>every plan.</em></h2>
                        </div>
                        <div class="home-services-heading-actions">
                            <p>From everyday drives to special occasions, find a vehicle that fits the way you travel.</p>
                            <div class="home-slider-controls" aria-label="Available services slider controls">
                                <button type="button" data-slider-direction="previous" data-slider-step aria-label="Show previous services" aria-controls="available-services-track">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14.5 5-7 7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <button type="button" data-slider-direction="next" data-slider-step aria-label="Show more services" aria-controls="available-services-track">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9.5 5 7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="home-slider-track home-services-grid" id="available-services-track" data-slider-track data-slider-autoplay data-slider-loop tabindex="0" role="region" aria-roledescription="carousel" aria-label="Available services">
                        <article class="home-service-card">
                            <span class="home-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" width="50" height="50" fill="none" aria-hidden="true">
                                    <path d="M5 19.5h22l-2.2-6.2a2 2 0 0 0-1.9-1.3H9.1a2 2 0 0 0-1.9 1.3L5 19.5Z" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
                                    <path d="M5 19.5v4h3m19-4v4h-3M9 19.5h14" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
                                    <circle cx="10" cy="20" r="1.1" fill="#fff" stroke="#fff"/>
                                    <circle cx="22" cy="20" r="1.1" fill="#fff" stroke="#fff"/>
                                </svg>
                            </span>
                            <span class="home-card-index">01</span>
                            <h3>Cars &amp; SUVs</h3>
                            <p>Comfortable choices for city plans, family days and longer drives across the island.</p>
                            <a class="home-service-more" href="#fleet" data-fleet-categories="Cars|SUVs">See More <span aria-hidden="true">↗</span></a>
                        </article>
                        <article class="home-service-card">
                            <span class="home-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" width="50" height="50" fill="none" aria-hidden="true">
                                    <path d="M4.5 10h15v12h-15zM19.5 14h5l3 4v4h-8z" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
                                    <path d="M8 22a2.5 2.5 0 1 0 5 0m7 0a2.5 2.5 0 1 0 5 0" stroke="#fff" stroke-width="2.2"/>
                                    <path d="M8 14h8m-8 4h5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="home-card-index">02</span>
                            <h3>Vans &amp; buses</h3>
                            <p>Bring family, friends and the extra luggage along for the ride.</p>
                            <a class="home-service-more" href="#fleet" data-fleet-categories="Vans|Buses">See More <span aria-hidden="true">↗</span></a>
                        </article>
                        <article class="home-service-card">
                            <span class="home-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" width="50" height="50" fill="none" aria-hidden="true">
                                    <circle cx="8" cy="22" r="4" stroke="#fff" stroke-width="2.2"/>
                                    <circle cx="24" cy="22" r="4" stroke="#fff" stroke-width="2.2"/>
                                    <path d="m8 22 5-9h5l6 9m-11-9 5 9H8m5-9 4-3m-1 12h8" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="home-card-index">03</span>
                            <h3>Motorcycles</h3>
                            <p>Take the scenic route at your own pace with a two-wheel option.</p>
                            <a class="home-service-more" href="#fleet" data-fleet-categories="Motorcycles">See More <span aria-hidden="true">↗</span></a>
                        </article>
                        <article class="home-service-card">
                            <span class="home-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" width="50" height="50" fill="none" aria-hidden="true">
                                    <path d="m16 4 3.2 7.1 7.8.8-5.8 5.3 1.6 7.7-6.8-3.9-6.8 3.9 1.6-7.7-5.8-5.3 7.8-.8L16 4Z" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="home-card-index">04</span>
                            <h3>Special occasions</h3>
                            <p>Explore luxury and wedding vehicles for the days you want to make memorable.</p>
                            <a class="home-service-more" href="#fleet" data-fleet-categories="Luxury Cars|Wedding Cars">See More <span aria-hidden="true">↗</span></a>
                        </article>
                    </div>
                    <div class="home-services-footer">
                        <p class="home-section-note">Vehicle options vary by availability. Explore the fleet for current choices.</p>
                    </div>
                </div>
            </section>

            <section class="home-section home-why" id="why-choose-us" aria-labelledby="why-choose-us-title">
                <div class="container">
                    <div class="home-section-heading home-section-heading-light">
                        <div>
                            <p class="eyebrow eyebrow-light">WHY CHOOSE US</p>
                            <h2 id="why-choose-us-title">A little more care <em>goes a long way.</em></h2>
                        </div>
                        <p>Good journeys begin with clear details and a team that cares about getting them right.</p>
                    </div>
                    <div class="home-reasons-grid">
                        <article class="home-reason">
                            <span class="home-reason-number">01</span>
                            <h3>Local, thoughtful service</h3>
                            <p>Talk through your plans with a team rooted in Kaluaggala, Hanwella.</p>
                        </article>
                        <article class="home-reason">
                            <span class="home-reason-number">02</span>
                            <h3>Clear daily rates</h3>
                            <p>See vehicle rates in Sri Lankan Rupees and confirm final details with our team.</p>
                        </article>
                        <article class="home-reason">
                            <span class="home-reason-number">03</span>
                            <h3>Options for every journey</h3>
                            <p>Browse cars, SUVs, vans, buses, motorcycles and special-occasion vehicles.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="home-section home-featured" id="featured-vehicles" aria-labelledby="featured-vehicles-title">
                <div class="container">
                    <div class="home-section-heading">
                        <div>
                            <p class="eyebrow">A FEW FLEET FAVOURITES</p>
                            <h2 id="featured-vehicles-title">Featured <em>vehicles.</em></h2>
                        </div>
                        <div class="home-slider-controls" aria-label="Featured vehicle slider controls">
                            <button type="button" data-slider-direction="previous" data-slider-step aria-label="Show previous vehicles" aria-controls="featured-vehicles-track">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14.5 5-7 7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" data-slider-direction="next" data-slider-step aria-label="Show more vehicles" aria-controls="featured-vehicles-track">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9.5 5 7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="home-slider">
                        <div class="home-slider-track home-vehicle-track" id="featured-vehicles-track" data-slider-track data-slider-autoplay tabindex="0" aria-label="Featured vehicles">
                            @forelse ($vehicles->take(6) as $vehicle)
                                <article class="home-vehicle-card">
                                    <a class="home-vehicle-image" href="#vehicle-detail-{{ $vehicle->id }}" aria-label="View details for {{ $vehicle->name }}">
                                        @if (!empty($vehicle->image_paths))
                                            <img src="{{ $vehicle->imageUrl($vehicle->image_paths[0]) }}" alt="{{ $vehicle->name }} {{ $vehicle->model }}" loading="lazy">
                                        @else
                                            <span class="home-vehicle-image-empty" aria-hidden="true">
                                                <svg viewBox="0 0 48 48" fill="none"><path d="M7 29h34l-3.4-9.2a3 3 0 0 0-2.8-2H13.2a3 3 0 0 0-2.8 2L7 29Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 29v5h5m29-5v5h-5M13 29h22" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="14" cy="29" r="1.5" fill="currentColor"/><circle cx="34" cy="29" r="1.5" fill="currentColor"/></svg>
                                            </span>
                                        @endif
                                        <span class="home-vehicle-category">{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</span>
                                    </a>
                                    <div class="home-vehicle-copy">
                                        <div>
                                            <h3>{{ $vehicle->name }}</h3>
                                            <p>{{ collect([$vehicle->brand, $vehicle->model, $vehicle->year])->filter()->join(' · ') }}</p>
                                        </div>
                                        <div class="home-vehicle-footer">
                                            <strong>Rs. {{ number_format($vehicle->daily_rate) }} <span>/ day</span></strong>
                                            <a href="#vehicle-detail-{{ $vehicle->id }}" aria-label="View {{ $vehicle->name }} details">View details <span aria-hidden="true">↗</span></a>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <p class="home-empty-state">Our fleet is being updated. Please check back soon for featured vehicles.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="home-featured-footer">
                        <p>Availability and final pricing are confirmed by our team.</p>
                        <a class="home-text-link" href="#fleet">Explore the full fleet <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </section>

            <section class="home-section home-process" id="how-it-works" aria-labelledby="how-it-works-title">
                <div class="container">
                    <div class="home-section-heading">
                        <div>
                            <p class="eyebrow">HOW IT WORKS</p>
                            <h2 id="how-it-works-title">From plans to <em>the open road.</em></h2>
                        </div>
                        <p>We keep the process clear, personal and easy to follow.</p>
                    </div>
                    <div class="home-steps-grid">
                        <article class="home-step">
                            <span class="home-step-number">01</span>
                            <h3>Explore your options</h3>
                            <p>Browse the fleet and find a vehicle category that suits your trip.</p>
                        </article>
                        <article class="home-step">
                            <span class="home-step-number">02</span>
                            <h3>Share your travel details</h3>
                            <p>Send a reservation request with your dates and pickup information.</p>
                        </article>
                        <article class="home-step">
                            <span class="home-step-number">03</span>
                            <h3>Confirm with our team</h3>
                            <p>We’ll follow up about availability and the details of your journey.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="home-section home-offers" id="special-offers" aria-labelledby="special-offers-title">
                <div class="container">
                    <div class="home-offer-panel">
                        <div class="home-offer-copy">
                            <p class="eyebrow eyebrow-light">SPECIAL OFFERS</p>
                            <h2 id="special-offers-title">Planning something <em>special?</em></h2>
                            <p>Offers and rates can vary with your dates and vehicle choice. Contact our local team to ask what’s currently available.</p>
                            <a class="btn btn-accent" href="#contact">Ask about current offers <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="home-offer-list">
                            <article>
                                <span>01</span>
                                <div><h3>Weekend escapes</h3><p>Find a vehicle for the places you’ve been meaning to see.</p></div>
                            </article>
                            <article>
                                <span>02</span>
                                <div><h3>Longer journeys</h3><p>Ask our team about rates for multi-day travel.</p></div>
                            </article>
                            <article>
                                <span>03</span>
                                <div><h3>Group occasions</h3><p>Explore van and bus options for travelling together.</p></div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            <section class="home-section home-destinations" id="popular-destinations" aria-labelledby="popular-destinations-title">
                <div class="container">
                    <div class="home-section-heading">
                        <div>
                            <p class="eyebrow">THE ISLAND IS YOURS TO EXPLORE</p>
                            <h2 id="popular-destinations-title">Popular Sri Lankan <em>destinations.</em></h2>
                        </div>
                        <div class="home-slider-controls" aria-label="Destination slider controls">
                            <button type="button" data-slider-direction="previous" data-slider-step aria-label="Show previous destinations" aria-controls="destinations-track">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14.5 5-7 7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" data-slider-direction="next" data-slider-step aria-label="Show more destinations" aria-controls="destinations-track">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9.5 5 7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="home-slider-track home-destination-track" id="destinations-track" data-slider-track data-slider-autoplay tabindex="0" role="region" aria-roledescription="carousel" aria-label="Popular Sri Lankan destinations" aria-live="off">
                        <article class="home-vehicle-card home-destination-card">
                            <div class="home-destination-image">
                                <img src="{{ asset('images/Ella.jpg') }}" alt="Train crossing the Nine Arch Bridge near Ella" loading="lazy" decoding="async">
                            </div>
                            <div class="home-destination-copy">
                                <span class="home-destination-area">BADULLA DISTRICT</span>
                                <h3>Ella</h3>
                                <p>Explore tea-country trails, waterfalls and mountain views.</p>
                                <span class="home-destination-vehicle">Recommended: SUV</span>
                            </div>
                        </article>
                        <article class="home-vehicle-card home-destination-card">
                            <div class="home-destination-image">
                                <img src="{{ asset('images/sri-lanka-fort-galle.jpeg') }}" alt="Galle lighthouse and fort on the southern coast" loading="lazy" decoding="async">
                            </div>
                            <div class="home-destination-copy">
                                <span class="home-destination-area">GALLE DISTRICT</span>
                                <h3>Galle</h3>
                                <p>Wander the old fort and enjoy Sri Lanka’s southern coast.</p>
                                <span class="home-destination-vehicle">Recommended: Car</span>
                            </div>
                        </article>
                        <article class="home-vehicle-card home-destination-card">
                            <div class="home-destination-image">
                                <img src="{{ asset('images/Sigiriya-Rock-Fortress-1.jpg') }}" alt="Sigiriya Rock Fortress above the surrounding gardens" loading="lazy" decoding="async">
                            </div>
                            <div class="home-destination-copy">
                                <span class="home-destination-area">MATALE DISTRICT</span>
                                <h3>Sigiriya</h3>
                                <p>Visit the iconic rock fortress and nearby cultural sites.</p>
                                <span class="home-destination-vehicle">Recommended: SUV</span>
                            </div>
                        </article>
                        <article class="home-vehicle-card home-destination-card">
                            <div class="home-destination-image">
                                <img src="{{ asset('images/Kandy_Sri_Lanka_-_Tempel_der_Zahn.jpg') }}" alt="Temple of the Tooth in Kandy" loading="lazy" decoding="async">
                            </div>
                            <div class="home-destination-copy">
                                <span class="home-destination-area">KANDY DISTRICT</span>
                                <h3>Kandy</h3>
                                <p>Discover lakeside paths, cultural landmarks and hill views.</p>
                                <span class="home-destination-vehicle">Recommended: Car</span>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="home-section home-reviews" id="customer-reviews" aria-labelledby="customer-reviews-title">
                <div class="container">
                    <div class="home-reviews-panel">
                        <div class="home-review-mark" aria-hidden="true">“</div>
                        <div class="home-review-copy">
                            <p class="eyebrow eyebrow-light">CUSTOMER REVIEWS</p>
                            <h2 id="customer-reviews-title">Your journey. <em>Your words.</em></h2>
                            <p>We’re making space for genuine stories from Northline travellers. Have rented with us? We’d love to hear what went well and what we could do better.</p>
                            <a class="home-review-link" href="#contact">Share your experience <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="home-review-note">
                            <span class="home-review-note-line"></span>
                            <span>Honest feedback<br>helps every journey.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="home-section home-faq" id="faqs" aria-labelledby="faqs-title">
                <div class="container">
                    <div class="home-faq-layout">
                        <div class="home-faq-heading">
                            <p class="eyebrow">GOOD TO KNOW</p>
                            <h2 id="faqs-title">Frequently asked <em>questions.</em></h2>
                            <p>Can’t find what you’re looking for? Our team is happy to help.</p>
                            <a class="home-text-link" href="#contact">Get in touch <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="home-faq-list">
                            <details>
                                <summary>How do I request a vehicle?</summary>
                                <p>Browse the fleet and send a reservation request with your travel dates and pickup details. Our team will follow up to discuss availability.</p>
                            </details>
                            <details>
                                <summary>Is my reservation confirmed when I submit a request?</summary>
                                <p>No. A request is not a confirmed booking. Your vehicle is confirmed only after our team checks availability and contacts you.</p>
                            </details>
                            <details>
                                <summary>How are vehicle rates displayed?</summary>
                                <p>Daily rates are shown in Sri Lankan Rupees. Availability and final pricing are confirmed by our team.</p>
                            </details>
                            <details>
                                <summary>What kinds of vehicles can I explore?</summary>
                                <p>Our fleet may include cars, SUVs, vans, buses, motorcycles, luxury and wedding vehicles. Options depend on current availability.</p>
                            </details>
                            <details>
                                <summary>Where is Northline Rentals based?</summary>
                                <p>We’re based in Kaluaggala, Hanwella, and serve the local community and beyond.</p>
                            </details>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <section class="reservation-section spa-view" id="reservation" aria-labelledby="reservation-title" hidden>
            <div class="container">
                <div class="reservation-card">
                    <div class="reservation-heading">
                        <div>
                            <p class="eyebrow">LET'S GET YOU MOVING</p>
                            <h2 id="reservation-title">Request a reservation</h2>
                            <p class="form-intro">Tell us what you need. Our team will check availability and get back to you.</p>
                        </div>
                        <span class="request-badge"><span aria-hidden="true">✦</span> Request only · no payment</span>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning" role="alert">{{ session('warning') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <strong>Please review your request.</strong> Correct the highlighted fields and try again.
                        </div>
                    @endif

                    <form action="{{ route('reservation-requests.store') }}" method="POST" class="reservation-form">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                <label for="customer_name">Your name</label>
                                <input id="customer_name" name="customer_name" type="text" autocomplete="name" placeholder="e.g. Alex Morgan" value="{{ old('customer_name') }}" required maxlength="120" @error('customer_name') aria-invalid="true" aria-describedby="customer_name_error" @enderror>
                                @error('customer_name')<span class="field-error" id="customer_name_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="email">Email address</label>
                                <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}" required maxlength="255" @error('email') aria-invalid="true" aria-describedby="email_error" @enderror>
                                @error('email')<span class="field-error" id="email_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="phone">Phone number</label>
                                <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}" required maxlength="40" @error('phone') aria-invalid="true" aria-describedby="phone_error" @enderror>
                                @error('phone')<span class="field-error" id="phone_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="vehicle_type">Vehicle type</label>
                                <select id="vehicle_type" name="vehicle_type" required @error('vehicle_type') aria-invalid="true" aria-describedby="vehicle_type_error" @enderror>
                                    <option value="" disabled @selected(old('vehicle_type') === null)>Choose a vehicle category</option>
                                    @foreach ($vehicleCategories as $vehicleCategory)
                                        <option value="{{ $vehicleCategory->name }}" @selected(old('vehicle_type') === $vehicleCategory->name)>{{ $vehicleCategory->name }}</option>
                                    @endforeach
                                </select>
                                @error('vehicle_type')<span class="field-error" id="vehicle_type_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="pickup_location">Pickup location</label>
                                <input id="pickup_location" name="pickup_location" type="text" placeholder="City, airport or address" value="{{ old('pickup_location') }}" required maxlength="180" @error('pickup_location') aria-invalid="true" aria-describedby="pickup_location_error" @enderror>
                                @error('pickup_location')<span class="field-error" id="pickup_location_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="return_location">Return location</label>
                                <input id="return_location" name="return_location" type="text" placeholder="City, airport or address" value="{{ old('return_location') }}" required maxlength="180" @error('return_location') aria-invalid="true" aria-describedby="return_location_error" @enderror>
                                @error('return_location')<span class="field-error" id="return_location_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="pickup_at">Pickup date &amp; time</label>
                                <input id="pickup_at" name="pickup_at" type="datetime-local" value="{{ old('pickup_at') }}" required @error('pickup_at') aria-invalid="true" aria-describedby="pickup_at_error" @enderror>
                                @error('pickup_at')<span class="field-error" id="pickup_at_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label for="return_at">Return date &amp; time</label>
                                <input id="return_at" name="return_at" type="datetime-local" value="{{ old('return_at') }}" required @error('return_at') aria-invalid="true" aria-describedby="return_at_error" @enderror>
                                @error('return_at')<span class="field-error" id="return_at_error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field field-wide">
                                <label for="message">Anything else we should know? <span>(optional)</span></label>
                                <textarea id="message" name="message" rows="3" placeholder="Share any details that will help us find the right ride." maxlength="2000" @error('message') aria-invalid="true" aria-describedby="message_error" @enderror>{{ old('message') }}</textarea>
                                @error('message')<span class="field-error" id="message_error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-footer">
                            <p><span aria-hidden="true">ⓘ</span> This is a request, not a confirmed booking. No payment is taken.</p>
                            <button class="btn btn-dark btn-submit" type="submit">Send request <span aria-hidden="true">↗</span></button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section class="section fleet-section spa-view" id="fleet" aria-labelledby="fleet-title" hidden>
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">THE RIGHT RIDE FOR EVERY ROAD</p>
                        <h2 id="fleet-title">Find your <em>kind</em> of drive.</h2>
                    </div>
                    <p>Choose a category, explore the vehicles and request the one that suits your journey.</p>
                </div>
                <div class="fleet-category-browser" role="group" aria-label="Browse vehicles by category">
                    <p class="fleet-category-label">Choose a vehicle category</p>
                    <div class="fleet-category-options">
                        @foreach ($vehicleCategories as $vehicleCategory)
                            <button class="fleet-category-option {{ $loop->first ? 'is-active' : '' }}" type="button" data-category-filter="{{ $vehicleCategory->id }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <span>{{ $vehicleCategory->name }}</span>
                                <small>{{ $vehicleCategory->vehicles->count() }}</small>
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach ($vehicleCategories as $vehicleCategory)
                    @php
                        $categoryImageVehicle = $vehicleCategory->vehicles->first(fn ($vehicle) => !empty($vehicle->image_paths));
                        $categoryImagePath = $categoryImageVehicle?->image_paths[0] ?? null;
                        $categoryImageUrl = $categoryImagePath ? $categoryImageVehicle->imageUrl($categoryImagePath) : null;
                    @endphp
                    <section class="category-introduction" data-category-introduction="{{ $vehicleCategory->id }}" aria-labelledby="category-title-{{ $vehicleCategory->id }}" @if (!$loop->first) hidden @endif>
                        <div class="category-introduction-image">
                            @if ($categoryImageUrl)
                                <img src="{{ $categoryImageUrl }}" alt="{{ $vehicleCategory->name }} vehicle" loading="lazy">
                            @else
                                <div class="category-introduction-no-image"><span>{{ $vehicleCategory->name }}</span></div>
                            @endif
                        </div>
                        <div class="category-introduction-copy">
                            <p class="eyebrow">EXPLORE THE CATEGORY</p>
                            <h3 id="category-title-{{ $vehicleCategory->id }}">{{ $vehicleCategory->name }}</h3>
                            <p>{{ $vehicleCategory->description }}</p>
                            <span class="category-vehicle-count">{{ $vehicleCategory->vehicles->count() }} {{ $vehicleCategory->vehicles->count() === 1 ? 'vehicle' : 'vehicles' }} in this category</span>
                        </div>
                    </section>
                @endforeach

                <div class="row g-4 fleet-grid">
                    @foreach ($vehicles as $vehicle)
                        <div class="col-md-6 col-xl-4 vehicle-column" data-category-id="{{ $vehicle->category_id }}">
                            <article class="car-card">
                                <div class="car-image">
                                    @if (!empty($vehicle->image_paths))
                                        <img src="{{ $vehicle->imageUrl($vehicle->image_paths[0]) }}" alt="{{ $vehicle->name }} {{ $vehicle->model }}" loading="lazy">
                                    @else
                                        <div class="car-image-empty" aria-label="No vehicle photo available"></div>
                                    @endif
                                    <span class="car-type">{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</span>
                                    <span class="vehicle-availability {{ $vehicle->is_available ? 'is-available' : 'is-unavailable' }}">{{ $vehicle->is_available ? 'Available' : 'Unavailable' }}</span>
                                </div>
                                <div class="car-body">
                                    <div class="car-title">
                                        <div><h3>{{ $vehicle->name }}</h3><span>{{ collect([$vehicle->brand, $vehicle->model, $vehicle->year])->filter()->join(' · ') }}</span></div>
                                    </div>
                                    <p class="vehicle-short-description">{{ \Illuminate\Support\Str::limit($vehicle->description, 115) }}</p>
                                    <div class="car-specs">
                                        <span>{{ $vehicle->seats }} seats</span>
                                        @if ($vehicle->fuel_type)<span>{{ $vehicle->fuel_type }}</span>@endif
                                        @if ($vehicle->transmission)<span>{{ $vehicle->transmission }}</span>@endif
                                    </div>
                                    <div class="car-price">
                                        <p><strong>Rs. {{ number_format($vehicle->daily_rate) }}</strong> <span>/ day</span></p>
                                        @if ($vehicle->is_available)
                                            <a href="#reservation" class="vehicle-request" data-vehicle-category="{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}" aria-label="Request {{ $vehicle->name }}">Request <span aria-hidden="true">↗</span></a>
                                        @else
                                            <span class="vehicle-request-disabled">Unavailable</span>
                                        @endif
                                    </div>
                                    <a class="vehicle-details-link" href="#vehicle-detail-{{ $vehicle->id }}">View details <span aria-hidden="true">↗</span></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <p class="fleet-empty" id="fleet-empty-message" hidden>There are no vehicles in this category yet. Please check back soon.</p>
                <p class="fleet-footnote">Daily rates are shown in Sri Lankan Rupees. Availability and final pricing are confirmed by our team.</p>
            </div>
        </section>

        @foreach ($vehicles as $vehicle)
            <section class="vehicle-detail-page spa-view" id="vehicle-detail-{{ $vehicle->id }}" aria-labelledby="vehicle-detail-title-{{ $vehicle->id }}" hidden>
                <div class="container">
                    <a class="vehicle-detail-back" href="#fleet">← Back to {{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</a>
                    <div class="row g-5 vehicle-detail-layout">
                        <div class="col-lg-7">
                            @if (!empty($vehicle->image_paths))
                                <div class="vehicle-detail-gallery" data-gallery>
                                    <img class="vehicle-detail-main-image" src="{{ $vehicle->imageUrl($vehicle->image_paths[0]) }}" alt="{{ $vehicle->name }} {{ $vehicle->model }}">
                                    @if (count($vehicle->image_paths) > 1)
                                        <div class="vehicle-gallery-thumbnails" aria-label="More photos of {{ $vehicle->name }}">
                                            @foreach ($vehicle->image_paths as $imagePath)
                                                <button class="vehicle-gallery-thumbnail {{ $loop->first ? 'is-active' : '' }}" type="button" data-gallery-thumbnail="{{ $vehicle->imageUrl($imagePath) }}" aria-label="Show photo {{ $loop->iteration }} of {{ $vehicle->name }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                                    <img src="{{ $vehicle->imageUrl($imagePath) }}" alt="" loading="lazy">
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="vehicle-detail-no-image">No vehicle photos have been added yet.</div>
                            @endif
                        </div>
                        <div class="col-lg-5 vehicle-detail-copy">
                            <p class="eyebrow">{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</p>
                            <span class="vehicle-availability {{ $vehicle->is_available ? 'is-available' : 'is-unavailable' }}">{{ $vehicle->is_available ? 'Available' : 'Unavailable' }}</span>
                            <h1 id="vehicle-detail-title-{{ $vehicle->id }}">{{ $vehicle->name }}</h1>
                            <p class="vehicle-detail-subtitle">{{ collect([$vehicle->brand, $vehicle->model, $vehicle->year])->filter()->join(' · ') }}</p>
                            <p class="vehicle-detail-description">{{ $vehicle->description }}</p>
                            <dl class="vehicle-detail-specs">
                                <div><dt>Category</dt><dd>{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</dd></div>
                                <div><dt>Brand</dt><dd>{{ $vehicle->brand ?: '—' }}</dd></div>
                                <div><dt>Model</dt><dd>{{ $vehicle->model }}</dd></div>
                                <div><dt>Year</dt><dd>{{ $vehicle->year ?: '—' }}</dd></div>
                                <div><dt>Seating capacity</dt><dd>{{ $vehicle->seats }} seats</dd></div>
                                <div><dt>Fuel type</dt><dd>{{ $vehicle->fuel_type ?: '—' }}</dd></div>
                                <div><dt>Transmission</dt><dd>{{ $vehicle->transmission ?: '—' }}</dd></div>
                            </dl>
                            @if (!empty($vehicle->features))
                                <div class="vehicle-detail-features"><h2>Features</h2><ul class="vehicle-features">@foreach ($vehicle->features as $feature)<li>{{ $feature }}</li>@endforeach</ul></div>
                            @endif
                            <div class="vehicle-detail-price"><strong>Rs. {{ number_format($vehicle->daily_rate) }}</strong><span>/ day</span></div>
                            @if ($vehicle->is_available)
                                <a class="btn btn-dark vehicle-request" href="#reservation" data-vehicle-category="{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}">Request this vehicle <span aria-hidden="true">↗</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        <section class="services-section section spa-view" id="services" aria-labelledby="services-title" hidden>
            <div class="container">
                <div class="section-heading section-heading-light">
                    <div><p class="eyebrow eyebrow-light">MORE THAN A SET OF KEYS</p><h2 id="services-title">Little things. <em>Big difference.</em></h2></div>
                    <p>A smoother trip starts before you turn the key. We take care of the details.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6"><article class="service-card"><span class="service-icon" aria-hidden="true">↗</span><h3>Ready when you are</h3><p>Every car is checked and cleaned before it reaches you. Just get in and get going.</p><a href="#fleet">Explore the fleet <span aria-hidden="true">↗</span></a></article></div>
                    <div class="col-md-6"><article class="service-card"><span class="service-icon" aria-hidden="true">＋</span><h3>Request a car</h3><p>Choose a vehicle category, share your travel dates and pickup details, and our team will follow up about availability.</p><a href="#reservation">Start a request <span aria-hidden="true">↗</span></a></article></div>
                </div>
            </div>
        </section>

        <section class="about-section section spa-view" id="about" aria-labelledby="about-title" hidden>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="about-visual">
                            <img src="{{ asset('images/download.png') }}" alt="Three cars on a scenic sunset road" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-6 about-copy">
                        <p class="eyebrow">A BETTER WAY TO GET THERE</p>
                        <h2 id="about-title">We believe the<br>journey <em>is the point.</em></h2>
                        <p class="about-lead">Northline started with a simple idea: renting a car should feel like the start of something good.</p>
                        <p>That means thoughtfully selected vehicles, honest guidance and people who care about getting the details right. Whether you’re heading across town or taking the long way home, we’re here to make the miles feel easy.</p>
                        <a class="text-link" href="#contact">Get to know us <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
                <div class="about-values-grid">
                    <article class="about-value-card">
                        <span class="eyebrow">OUR MISSION</span>
                        <h3>Make every trip easier.</h3>
                        <p>Offer dependable vehicles, clear information and thoughtful service so customers can travel with confidence.</p>
                    </article>
                    <article class="about-value-card">
                        <span class="eyebrow">OUR VISION</span>
                        <h3>Better journeys for everyone.</h3>
                        <p>Be the trusted local choice that helps people reach the places and moments that matter to them.</p>
                    </article>
                    <article class="about-value-card">
                        <span class="eyebrow">OUR HISTORY</span>
                        <h3>Built around the journey.</h3>
                        <p>Northline began with a simple belief: renting a car should feel like the beginning of something good. Our story is shaped by local journeys, personal service and the people who travel with us.</p>
                    </article>
                    <article class="about-value-card">
                        <span class="eyebrow">OUR SERVICES</span>
                        <h3>A ride for every kind of trip.</h3>
                        <p>Explore cars, SUVs, vans, buses, motorcycles, luxury and wedding vehicles. Choose a category and send us your trip details; our team will confirm availability.</p>
                        <a class="about-services-link" href="#services">Explore services <span aria-hidden="true">↗</span></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact-section section spa-view" id="contact" aria-labelledby="contact-title" hidden>
            <div class="container">
                <div class="contact-panel">
                    <div class="contact-copy">
                        <p class="eyebrow eyebrow-light">WE'RE HERE TO HELP</p>
                        <h2 id="contact-title">Questions before<br>you hit the <em>road?</em></h2>
                        <p>Our team is happy to help with vehicle options, pickup details or anything else on your mind.</p>
                        <button class="btn btn-accent" type="button" data-contact-modal-open>Send us a note <span aria-hidden="true">↗</span></button>
                        <dialog class="contact-modal" id="contact-message-modal" aria-labelledby="contact-modal-title" data-auto-open="{{ ($errors->getBag('contact')->any() || session('contact_success') || session('contact_warning')) ? 'true' : 'false' }}">
                            <div class="contact-modal-header">
                                <div><p class="eyebrow">GET IN TOUCH</p><h3 id="contact-modal-title">Send us a note</h3><p>Leave your details and our team will get back to you.</p></div>
                                <button class="contact-modal-close" type="button" aria-label="Close message form" data-contact-modal-close>&times;</button>
                            </div>
                            <form class="contact-note-form" action="{{ route('contact-messages.store') }}" method="POST">
                                @csrf
                                @if (session('contact_success'))
                                    <div class="contact-form-success" role="status">{{ session('contact_success') }}</div>
                                @endif
                                @if (session('contact_warning'))
                                    <div class="contact-form-errors" role="alert">{{ session('contact_warning') }}</div>
                                @endif
                                @if ($errors->getBag('contact')->any())
                                    <div class="contact-form-errors" role="alert">Please check the highlighted fields and try again.</div>
                                @endif
                                <div class="contact-form-grid">
                                    <div class="contact-form-field">
                                        <label for="contact-name">Name</label>
                                        <input id="contact-name" name="name" type="text" value="{{ old('name') }}" maxlength="120" autocomplete="name" required @error('name', 'contact') aria-invalid="true" @enderror>
                                        @error('name', 'contact')<span class="contact-field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="contact-form-field">
                                        <label for="contact-email">Email</label>
                                        <input id="contact-email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required @error('email', 'contact') aria-invalid="true" @enderror>
                                        @error('email', 'contact')<span class="contact-field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="contact-form-field contact-form-wide">
                                        <label for="contact-phone">Phone number</label>
                                        <input id="contact-phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" required @error('phone', 'contact') aria-invalid="true" @enderror>
                                        @error('phone', 'contact')<span class="contact-field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="contact-form-field contact-form-wide">
                                        <label for="contact-message">Your message</label>
                                        <textarea id="contact-message" name="message" maxlength="3000" required>{{ old('message') }}</textarea>
                                        @error('message', 'contact')<span class="contact-field-error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <button class="btn btn-accent" type="submit">Send message</button>
                            </form>
                        </dialog>
                    </div>
                    <div class="contact-details">
                        <div class="contact-detail-item"><svg class="contact-detail-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.5h3l1.3 4-2 1.7a15 15 0 0 0 5.5 5.5l1.7-2 4 1.3v3c0 1.1-.9 2-2 2C10.4 19 5 13.6 5 7.5c0-1.1.9-2 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><div class="contact-detail-copy"><span class="contact-label">GIVE US A CALL</span><a href="tel:+94705858000">+94 70 585 8000</a></div></div>
                        <div class="contact-detail-item"><svg class="contact-detail-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><div class="contact-detail-copy"><span class="contact-label">SEND AN EMAIL</span><a href="mailto:neluwasana4@gmail.com">neluwasana4@gmail.com</a><span>We usually reply within one business day.</span></div></div>
                        <div class="contact-detail-item">
                            <svg class="contact-detail-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <div class="contact-detail-copy"><span class="contact-label">OPENING HOURS</span><strong>Open Daily</strong><span>Monday – Sunday</span><span>8:00 AM – 8:00 PM</span></div>
                        </div>
                        <div class="contact-detail-item">
                            <svg class="contact-detail-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                            <div class="contact-detail-copy"><span class="contact-label">FIND OUR HOME BASE</span><p>Kaluaggala, Hanwella</p><span>Serving the local community and beyond</span></div>
                        </div>
                    </div>
                    <div class="contact-map-card">
                        <div class="contact-map-frame">
                            <iframe
                                title="Map showing Kaluaggala, Hanwella"
                                src="https://maps.google.com/maps?q=Kaluaggala%2C%20Hanwella%2C%20Sri%20Lanka&z=14&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                            </iframe>
                            <span class="contact-map-tag"><span aria-hidden="true">●</span> KALUAGGALA · HANWELLA</span>
                        </div>
                        <div class="contact-map-footer">
                            <div>
                                <span class="contact-label">FIND OUR HOME BASE</span>
                                <strong>Kaluaggala, Hanwella</strong>
                                <span>Serving the local community and beyond</span>
                            </div>
                            <a class="contact-directions" href="https://www.google.com/maps/dir/?api=1&destination=Kaluaggala%2C%20Hanwella%2C%20Sri%20Lanka" target="_blank" rel="noopener noreferrer">
                                Get Directions <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="brand brand-footer" href="#home">
                        <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M7 25.5h26l-2.7-8.2a3 3 0 0 0-2.9-2.1H12.6a3 3 0 0 0-2.9 2.1L7 25.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M7 25.5v4.2h4.2m21.8-4.2v4.2h-4.2M12 25.5h16M13 30h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="13" cy="25.5" r="1.5" fill="currentColor"/><circle cx="27" cy="25.5" r="1.5" fill="currentColor"/></svg></span>
                        <span class="brand-name">NORTHLINE<span>RENTALS</span></span>
                    </a>
                    <p>Good cars. Better stories.<br>Let’s make yours a good one.</p>
                </div>
                <div class="footer-links"><span class="contact-label">EXPLORE</span><a href="#fleet">Our fleet</a><a href="#services">Services</a><a href="#about">About</a><a href="#contact">Contact</a></div>
                <div class="footer-contact">
                    <span class="contact-label">GET IN TOUCH</span>
                    <div class="footer-contact-list">
                        <a class="footer-contact-item" href="mailto:neluwasana4@gmail.com">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 6.5h17v11h-17zM4 7l8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span><span class="footer-contact-label">Email</span><span class="footer-contact-value">neluwasana4@gmail.com</span></span>
                        </a>
                        <a class="footer-contact-item" href="tel:+94705858000">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3.5h3l1.3 4-2 1.7a15 15 0 0 0 5.5 5.5l1.7-2 4 1.3v3c0 1.1-.9 2-2 2C10.4 19 5 13.6 5 7.5c0-1.1.9-2 2-2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span><span class="footer-contact-label">Phone</span><span class="footer-contact-value">+94 70 585 8000</span></span>
                        </a>
                        <div class="footer-contact-item">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                            <span><span class="footer-contact-label">Address</span><span class="footer-contact-value">Kaluaggala, Hanwella</span></span>
                        </div>
                    </div>
                </div>
                <div class="footer-social">
                    <span class="contact-label">FOLLOW THE JOURNEY</span>
                    <div>
                        <a class="social-instagram" href="https://www.instagram.com/" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="instagram-gradient" x1="3" y1="21" x2="21" y2="3" gradientUnits="userSpaceOnUse"><stop stop-color="#feda75"/><stop offset=".35" stop-color="#fa7e1e"/><stop offset=".65" stop-color="#d62976"/><stop offset="1" stop-color="#4f5bd5"/></linearGradient></defs><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="url(#instagram-gradient)" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="url(#instagram-gradient)" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="#d62976"/></svg>
                        </a>
                        <a class="social-facebook" href="https://www.facebook.com/" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V10H7.3v3h2.8v8h3.4Z"/></svg>
                        </a>
                        <a class="social-whatsapp" href="https://wa.me/94705858000" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a9.8 9.8 0 0 0-8.4 14.8L2.3 22l5.3-1.4A9.9 9.9 0 1 0 12 2Zm0 17.9a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8.9-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.3.1-.5l.4-.4.2-.4v-.4c0-.1-.5-1.3-.7-1.8-.2-.5-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3.9 2.4c.1.2 1.6 2.5 3.9 3.5.5.2.9.4 1.2.5.5.2 1 .2 1.4.1.4-.1 1.4-.6 1.6-1.1.2-.5.2-1 .2-1.1-.1 0-.3-.1-.5-.2Z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom"><span>© {{ now()->year }} Northline Rentals. All rights reserved.</span><span>Reservation requests are subject to availability and are not confirmed bookings.</span></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const spaViews = [...document.querySelectorAll('#main-content .spa-view')];
        const homeContent = document.getElementById('home-content');

        const showView = (viewId, updateHistory = true) => {
            const selectedView = spaViews.find((view) => view.id === viewId) || spaViews[0];

            spaViews.forEach((view) => {
                view.hidden = view !== selectedView;
            });

            if (homeContent) {
                homeContent.hidden = selectedView.id !== 'home';
            }

            if (updateHistory) {
                history.pushState({ view: selectedView.id }, '', `#${selectedView.id}`);
            }

            window.scrollTo({ top: 0, behavior: 'instant' });
        };

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href^="#"]');
            if (!link) return;

            const viewId = decodeURIComponent(link.getAttribute('href').slice(1));
            if (!spaViews.some((view) => view.id === viewId)) return;

            event.preventDefault();
            showView(viewId);

            const menu = document.getElementById('mainMenu');
            if (menu?.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        });

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const initializeHeroDetailsSlider = () => {
            const hero = document.getElementById('home');
            const slides = hero ? [...hero.querySelectorAll('[data-hero-slide]')] : [];
            const video = hero?.querySelector('[data-hero-background-video]');
            if (!hero || slides.length < 2) return;

            let activeIndex = 0;
            let autoplayTimer = null;
            let transitionTimer = null;
            let isTransitioning = false;

            const stopAutoplay = () => {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
            };

            const showNextSlide = () => {
                if (isTransitioning) return;

                isTransitioning = true;
                const currentSlide = slides[activeIndex];
                const nextIndex = (activeIndex + 1) % slides.length;
                const nextSlide = slides[nextIndex];

                const finishSlideChange = () => {
                    window.clearTimeout(transitionTimer);
                    currentSlide.removeEventListener('transitionend', handleSlideExit);
                    currentSlide.classList.remove('is-leaving');
                    activeIndex = nextIndex;
                    isTransitioning = false;
                    updateVideoPlayback();
                };

                const handleSlideExit = (event) => {
                    if (event.target === currentSlide && event.propertyName === 'transform') {
                        finishSlideChange();
                    }
                };

                currentSlide.addEventListener('transitionend', handleSlideExit);
                nextSlide.classList.add('is-active');
                nextSlide.setAttribute('aria-hidden', 'false');
                currentSlide.classList.remove('is-active');
                currentSlide.classList.add('is-leaving');
                currentSlide.setAttribute('aria-hidden', 'true');

                if (prefersReducedMotion) {
                    finishSlideChange();
                } else {
                    transitionTimer = window.setTimeout(finishSlideChange, 450);
                }
            };

            const updateVideoPlayback = () => {
                if (!video) return;

                if (activeIndex === 1 && !document.hidden) {
                    video.play().catch((error) => {
                        console.error('Unable to play the Welcome slide video.', error);
                    });
                } else {
                    video.pause();
                }
            };

            const startAutoplay = () => {
                if (document.hidden || autoplayTimer !== null) {
                    return;
                }

                autoplayTimer = window.setInterval(() => {
                    if (!hero.hidden && hero.getClientRects().length > 0) {
                        showNextSlide();
                    }
                }, 5000);
            };

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopAutoplay();
                    video?.pause();
                } else {
                    startAutoplay();
                    updateVideoPlayback();
                }
            });

            startAutoplay();
        };

        initializeHeroDetailsSlider();

        const initializeLoopingServicesSlider = (track) => {
            const originalCards = Array.from(track.children);
            const cloneCount = Math.min(3, originalCards.length);
            if (originalCards.length < 2) return;

            const createClone = (card) => {
                const clone = card.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('a, button, [tabindex]').forEach((element) => {
                    element.setAttribute('tabindex', '-1');
                });
                return clone;
            };

            originalCards.slice(-cloneCount).forEach((card) => {
                track.prepend(createClone(card));
            });
            originalCards.slice(0, cloneCount).forEach((card) => {
                track.append(createClone(card));
            });

            const getCardStep = () => {
                const firstCard = track.firstElementChild;
                if (!firstCard) return 0;

                const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
                return firstCard.getBoundingClientRect().width + gap;
            };

            const setPosition = (cardIndex) => {
                const cardStep = getCardStep();
                if (cardStep <= 0) return;

                const previousScrollBehavior = track.style.scrollBehavior;
                track.style.scrollBehavior = 'auto';
                track.scrollLeft = cardIndex * cardStep;
                window.requestAnimationFrame(() => {
                    track.style.scrollBehavior = previousScrollBehavior;
                });
            };

            const normalizePosition = () => {
                const cardStep = getCardStep();
                if (cardStep <= 0) return;

                const currentIndex = Math.round(track.scrollLeft / cardStep);
                const originalEnd = cloneCount + originalCards.length;
                if (currentIndex < cloneCount) {
                    setPosition(currentIndex + originalCards.length);
                } else if (currentIndex >= originalEnd) {
                    setPosition(currentIndex - originalCards.length);
                }
            };

            let scrollEndTimer = null;
            track.addEventListener('scroll', () => {
                window.clearTimeout(scrollEndTimer);
                scrollEndTimer = window.setTimeout(normalizePosition, 140);
            }, { passive: true });
            track.addEventListener('scrollend', normalizePosition);
            window.addEventListener('resize', () => setPosition(cloneCount));

            setPosition(cloneCount);
        };

        document.querySelectorAll('[data-slider-loop]').forEach(initializeLoopingServicesSlider);

        const moveSliderByCard = (track, direction) => {
            const firstCard = track.firstElementChild;
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (!firstCard || maxScroll <= 1) return;

            const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
            const cardStep = firstCard.getBoundingClientRect().width + gap;
            const target = track.hasAttribute('data-slider-loop')
                ? Math.max(0, Math.min(track.scrollLeft + direction * cardStep, maxScroll))
                : direction > 0
                    ? (track.scrollLeft >= maxScroll - 2 ? 0 : Math.min(track.scrollLeft + cardStep, maxScroll))
                    : (track.scrollLeft <= 2 ? maxScroll : Math.max(track.scrollLeft - cardStep, 0));

            track.scrollTo({
                left: target,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        };

        document.querySelectorAll('[data-slider-direction]').forEach((button) => {
            const track = document.getElementById(button.getAttribute('aria-controls'));
            if (!track) return;

            button.addEventListener('click', () => {
                const direction = button.dataset.sliderDirection === 'next' ? 1 : -1;

                if (button.hasAttribute('data-slider-step')) {
                    moveSliderByCard(track, direction);
                } else {
                    track.scrollBy({
                        left: direction * track.clientWidth * 0.8,
                        behavior: 'smooth',
                    });
                }
            });
        });

        document.querySelectorAll('[data-slider-track][data-slider-autoplay]').forEach((track) => {
            const section = track.closest('.home-section');
            if (!section) return;

            const updateControls = () => {
                const hasOverflow = track.scrollWidth > track.clientWidth + 1;
                document.querySelectorAll('[data-slider-step]').forEach((button) => {
                    if (button.getAttribute('aria-controls') === track.id) {
                        button.disabled = !hasOverflow;
                    }
                });
            };

            let autoplayTimer = null;
            let isHovered = false;
            let isFocused = false;

            const stopAutoplay = () => {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
            };

            const startAutoplay = () => {
                if (prefersReducedMotion || isHovered || isFocused || autoplayTimer !== null
                    || track.scrollWidth <= track.clientWidth + 1) {
                    return;
                }

                autoplayTimer = window.setInterval(() => {
                    if (track.getClientRects().length > 0) {
                        moveSliderByCard(track, 1);
                    }
                }, 5000);
            };

            section.addEventListener('mouseenter', () => {
                isHovered = true;
                stopAutoplay();
            });
            section.addEventListener('mouseleave', () => {
                isHovered = false;
                startAutoplay();
            });
            section.addEventListener('focusin', () => {
                isFocused = true;
                stopAutoplay();
            });
            section.addEventListener('focusout', (event) => {
                if (!section.contains(event.relatedTarget)) {
                    isFocused = false;
                    startAutoplay();
                }
            });
            window.addEventListener('resize', () => {
                updateControls();
                stopAutoplay();
                startAutoplay();
            });

            updateControls();
            startAutoplay();
        });

        window.addEventListener('popstate', () => {
            showView(decodeURIComponent(window.location.hash.slice(1)) || 'home', false);
        });

        if (window.location.hash) {
            showView(decodeURIComponent(window.location.hash.slice(1)), false);
        }

        const pickupInput = document.getElementById('pickup_at');
        const returnInput = document.getElementById('return_at');

        if (pickupInput && returnInput) {
            pickupInput.addEventListener('change', () => {
                returnInput.min = pickupInput.value;
            });
        }

        const vehicleTypeSelect = document.getElementById('vehicle_type');

        const categoryOptions = [...document.querySelectorAll('.fleet-category-option')];
        const categoryIntroductions = [...document.querySelectorAll('[data-category-introduction]')];
        const vehicleColumns = [...document.querySelectorAll('.vehicle-column')];
        const emptyCategoryMessage = document.getElementById('fleet-empty-message');

        const selectCategories = (categoryIds) => {
            const selectedCategoryIds = new Set(categoryIds);

            categoryOptions.forEach((option) => {
                const isSelected = selectedCategoryIds.has(option.dataset.categoryFilter);
                option.classList.toggle('is-active', isSelected);
                option.setAttribute('aria-pressed', String(isSelected));
            });

            categoryIntroductions.forEach((introduction) => {
                introduction.hidden = introduction.dataset.categoryIntroduction !== categoryIds[0];
            });

            let visibleVehicleCount = 0;
            vehicleColumns.forEach((vehicleColumn) => {
                vehicleColumn.hidden = !selectedCategoryIds.has(vehicleColumn.dataset.categoryId);
                if (!vehicleColumn.hidden) visibleVehicleCount++;
            });

            if (emptyCategoryMessage) {
                emptyCategoryMessage.hidden = visibleVehicleCount > 0;
            }
        };

        const selectCategory = (categoryId) => selectCategories([categoryId]);

        categoryOptions.forEach((option) => {
            option.addEventListener('click', () => selectCategory(option.dataset.categoryFilter));
        });

        const normalizeCategoryName = (name) => name.trim().replace(/\s+/g, ' ').toLowerCase();
        document.querySelectorAll('[data-fleet-categories]').forEach((link) => {
            link.addEventListener('click', () => {
                const requestedCategories = new Set(
                    link.dataset.fleetCategories.split('|').map(normalizeCategoryName),
                );
                const matchingCategoryIds = categoryOptions
                    .filter((option) => {
                        const categoryName = option.querySelector('span')?.textContent ?? '';
                        return requestedCategories.has(normalizeCategoryName(categoryName));
                    })
                    .map((option) => option.dataset.categoryFilter);

                if (matchingCategoryIds.length > 0) {
                    selectCategories(matchingCategoryIds);
                }
            });
        });

        if (categoryOptions.length > 0) {
            selectCategory(categoryOptions[0].dataset.categoryFilter);
        }

        document.querySelectorAll('[data-gallery-thumbnail]').forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => {
                const gallery = thumbnail.closest('[data-gallery]');
                const mainImage = gallery?.querySelector('.vehicle-detail-main-image');
                if (!mainImage) return;

                mainImage.src = thumbnail.dataset.galleryThumbnail;
                gallery.querySelectorAll('[data-gallery-thumbnail]').forEach((button) => {
                    const isActive = button === thumbnail;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                });
            });
        });

        document.querySelectorAll('.vehicle-request').forEach((requestLink) => {
            requestLink.addEventListener('click', () => {
                if (vehicleTypeSelect) {
                    vehicleTypeSelect.value = requestLink.dataset.vehicleCategory;
                }
            });
        });

        const contactModal = document.getElementById('contact-message-modal');
        const contactModalTrigger = document.querySelector('[data-contact-modal-open]');

        if (contactModal && contactModalTrigger) {
            const closeContactModal = contactModal.querySelector('[data-contact-modal-close]');

            contactModalTrigger.addEventListener('click', () => contactModal.showModal());
            closeContactModal?.addEventListener('click', () => contactModal.close());
            contactModal.addEventListener('click', (event) => {
                if (event.target === contactModal) contactModal.close();
            });

            if (contactModal.dataset.autoOpen === 'true') {
                contactModal.showModal();
            }
        }
    </script>
</body>
</html>
