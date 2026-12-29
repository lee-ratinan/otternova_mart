<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Every page is under its language: /{locale}/..., one of Config\App::$supportedLocales, which the framework makes the
// request's locale. An address without one (typed in, or linked from an email or another OtterNova app) is sent on to
// the same page under the visitor's language.
// A business may not have a page's name or a locale as its slug: a new page's name goes in otternova_api's
// App\Libraries\MartAddress too, and a new locale in its Config\App::$supportedLocales.
$routes->useSupportedLocalesOnly(true);
$routes->addPlaceholder('unlocalized', '(?!(?:' . implode('|', config('App')->supportedLocales) . ')(?:/|$)).+');
$routes->get('/', 'Home::toLocale');
$routes->get('(:unlocalized)', 'Home::toLocale');

$routes->group('{locale}', static function (RouteCollection $routes): void {
    $routes->get('/', 'Home::index');
    $routes->get('search', 'Home::searchResults'); // use ?q=xxx
    $routes->get('terms-of-service', 'Home::termsOfService');
    $routes->get('terms-of-service/v/(:segment)', 'Home::termsOfService/$1'); // an earlier version, by its label
    $routes->get('privacy-policy', 'Home::privacyPolicy');
    $routes->get('privacy-policy/v/(:segment)', 'Home::privacyPolicy/$1'); // an earlier version, by its label
    // OtterNova's announcements shown now, for the line at the top of the mart's own pages (JSON); under _/ so that no
    // business slug can be taken for it
    $routes->get('_/announcements', 'Home::announcements');
    $routes->get('_/promotion/(:segment)', 'Home::promotion/$1'); // a business's promotion, for its shop pages

    // BUSINESS //
    // product info page
    $routes->get('(:any)/product/(:any)', 'Business::productInfo/$1/$2');
    // service info page
    $routes->get('(:any)/service/(:any)', 'Business::serviceInfo/$1/$2');
    //       - search sessions
    $routes->get('(:any)/search-sessions', 'Business::serviceSessions/$1');
    //       - search available slots
    $routes->get('(:any)/search-slots', 'Business::serviceSlots/$1');
    // cart page
    $routes->get('(:any)/cart', 'Business::cart/$1');
    // checkout page
    $routes->get('(:any)/checkout', 'Business::checkout/$1');
    // an order's payment, for the browser that placed it
    $routes->get('(:any)/payment/(:any)', 'Business::payment/$1/$2');
    // the customer says they paid it (a reference, a slip)
    $routes->post('(:any)/payment/(:any)/report', 'Business::reportPayment/$1/$2');
    // check my order status
    $routes->get('(:any)/check-order-status', 'Business::checkOrderStatus/$1'); // the form: order number + email or telephone
    $routes->get('(:any)/check-order-status/(:any)', 'Business::checkOrderStatus/$1/$2'); // the order, once this browser has matched them
    // my order history: asked for by email address, opened by the emailed link
    $routes->get('(:any)/my-order-history', 'Business::myOrderHistory/$1');
    $routes->get('(:any)/my-order-history/open', 'Business::openOrderHistory/$1');
    $routes->post('(:any)/my-order-history/open', 'Business::confirmOrderHistory/$1');
    $routes->post('(:any)/my-order-history/sign-out', 'Business::signOutOrderHistory/$1');
    // other businesses' page
    // the pages a business designs itself (the home page is /{business} below), and a design shown with sample texts
    // for the Client app while the business picks one
    $routes->get('(:any)/pages/(:segment)', 'Business::showBusinessPages/$1/$2');
    $routes->get('(:any)/design-preview/(:segment)', 'Business::designPreview/$1/$2');
    $routes->get('(:any)/contact-us', 'Business::contactUs/$1'); // the business's contact details and its stores
    $routes->get('(:any)/policies', 'Business::policies/$1'); // whom it is for, tips, charges, booking and cancellation
    $routes->get('(:any)/report', 'Business::report/$1'); // report the business, or ?item= one of its products or services, to OtterNova
    $routes->get('(:any)/staff', 'Business::staff/$1'); // the people it shows, when it shows any
    // business main page
    $routes->get('(:any)/home', 'Business::systemHome/$1'); // show main home
    $routes->get('(:any)', 'Business::ownHome/$1'); // show self-built home if exist, otherwise show main home
    // POST
    $routes->post('(:any)/search-sessions', 'Business::searchSessions/$1');
    $routes->post('(:any)/search-slots', 'Business::searchSlots/$1');
    $routes->post('(:any)/add-to-cart', 'Business::addToCart/$1');
    $routes->post('(:any)/remove-from-cart', 'Business::removeFromCart/$1');
    $routes->post('(:any)/update-cart', 'Business::updateCart/$1');
    $routes->post('(:any)/clear-cart', 'Business::clearCart/$1');
    $routes->post('(:any)/checkout-init', 'Business::checkoutInit/$1');
    $routes->post('(:any)/checkout-confirm', 'Business::checkoutConfirm/$1');
    $routes->post('(:any)/checkout-quote', 'Business::checkoutQuote/$1');
    $routes->post('(:any)/retrieve-order-status', 'Business::retrieveOrderStatus/$1');
    $routes->post('(:any)/contact-us/send', 'Business::sendMessage/$1'); // the contact form, to v1/mart/message
    $routes->post('(:any)/report/send', 'Business::sendReport/$1'); // the report form, to v1/mart/report
    $routes->post('(:any)/retrieve-order-history', 'Business::retrieveOrderHistory/$1');
});
