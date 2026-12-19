<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => 'Skip to main content',
        'scroll-top'      => 'Back to top',
        'menu'            => 'Menu',
    ],
    'page'       => [
        'home'             => 'Home',
        'search'           => 'Search Results',
        'terms-of-service' => 'Terms of Service',
        'privacy-policy'   => 'Privacy Policy',
        'not-found'        => 'Page Not Found',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => 'We can’t find that page',
        'text'    => 'The address may be mistyped, or the page may have moved or no longer exist.',
        'home'    => 'Go to the home page',
        'search'  => 'Search for a shop',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => 'Search',
        'label'        => 'Search for a shop',
        'placeholder'  => 'Search shops by name or what they offer…',
        'title-for'    => 'Results for “{0}”',
        'prompt'       => 'Search for a shop',
        'prompt-help'  => 'Type a shop’s name, or what you are looking for, such as “Thai massage”.',
        'none'         => 'No shops found for “{0}”',
        'none-help'    => 'Try fewer words, or another word for the same thing.',
        'failed'       => 'The search is not working right now. Please try again in a moment.',
        'count'        => '{0, plural, =1{# shop found} other{# shops found}}',
        'reviews'      => '{0, plural, =1{(# review)} other{(# reviews)}}',
        'adults-only'  => 'For adults only',
        'pages'        => 'Pages of results',
        'previous'     => 'Previous page',
        'next'         => 'Next page',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => 'OtterNovaMart (OtterNova Marketplace): buy products, book appointments, and join classes, tours, and events at independent shops on OtterNova.',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, marketplace, online shopping, online booking, appointments, classes, tours, events, independent shops',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => 'City street between tall glass buildings',
            'booked'    => 'Customer on a sofa at home, smiling at a phone that shows a confirmed yoga class booking',
            'arrival'   => 'Customer at a Thai spa’s front desk, showing a phone and saying, “Hi, I have a booking at 13:00!”',
            'reception' => 'Receptionist at a Japanese language school handing a document to a student with a backpack',
            'friends'   => 'Two friends in colorful hoodies looking at a laptop together in a café',
            'team'      => 'Colleagues giving each other a high five over a busy meeting table',
            'owners'    => 'Six smiling people standing side by side in a brick-walled office',
        ],
        'hero'             => [
            'eyebrow'    => 'Shops on OtterNova',
            'title'      => 'Book, reserve, and shop in one place.',
            'lead'       => 'OtterNovaMart is where small businesses take bookings and sell their products. Each shop has its own page, its own prices, and its own way of getting things to you.',
            'find-order' => 'Find my order',
            'for-owners' => 'Run a business?',
        ],
        'stack'            => [
            'booking'   => 'Book a time',
            'easy'      => 'Easy to Use',
            'easy-note' => 'Track booking/payment anywhere',
        ],
        'what'             => [
            'title'        => 'What you can do at a shop',
            'lead'         => 'Every shop chooses what it offers. Most offer one or more of these.',
            'products'     => [
                'title' => 'Buy products',
                'text'  => 'Choose a size or color, add it to your cart, and check out. The shop tells you how it ships or where to pick up.',
            ],
            'appointments' => [
                'title' => 'Book appointments',
                'text'  => 'See the times that are free at the store you want, with the person you want, and book one.',
            ],
            'sessions'     => [
                'title' => 'Join sessions',
                'text'  => 'Classes, tours, and events run at set times. Pick a date and take a place before it fills up.',
            ],
        ],
        'orders'           => [
            'title'   => 'Looking for an order?',
            'lead'    => 'Each order belongs to the shop you placed it with, so the way back is through that shop.',
            'email'   => [
                'title' => 'Open your confirmation email',
                'text'  => 'It has your order number and a link straight to the shop where you placed it.',
            ],
            'status'  => [
                'title' => 'Check the order status',
                'text'  => 'On the shop’s page, choose “Check Order Status” at the bottom and enter your order number with your email address or telephone number.',
            ],
            'history' => [
                'title' => 'See all your orders with that shop',
                'text'  => 'Choose “My Order History” and enter your email address. We’ll email you a link that opens every order you placed there.',
            ],
            'help'    => [
                'title' => 'Can’t find the email?',
                'text'  => 'Look in your spam or promotions folder first. If it isn’t there, contact the shop: its phone number and email address are at the bottom of every one of its pages.',
            ],
        ],
        'owners'           => [
            'title' => 'Run a business?',
            'text'  => 'Put your services and products online with OtterNova.',
            'cta'   => 'See how it works',
            'start' => 'Start for free',
        ],
    ],
];
