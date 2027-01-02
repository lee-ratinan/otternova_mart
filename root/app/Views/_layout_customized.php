<?php
/**
 * The layout of the pages a business designs itself (customizedPage.php): the business's colours and typefaces
 * (v1/mart/site's theme, Business::layout()), its menu of published pages, and the styles every section shares.
 *
 * @var string      $locale
 * @var string      $page_title
 * @var string      $business_name
 * @var string|null $meta_description
 * @var string|null $meta_keywords
 * @var array       $css              {fonts: {--*-font: value}, colors: {--*-color: value}}
 * @var string|null $google_fonts_url
 * @var array|null  $logo             {url, shape}
 * @var list<array> $menu             {name, url, current}: the published pages, the home page first
 * @var string      $system_home_url  /{business}/home, the system's home with the products and services
 * @var string      $system_home_name 'Catalog' beside the business's own home page, else 'Home'
 * @var string      $business_slug
 * @var array       $site             v1/mart/site: business {name, slogan, description, contact, country_code, shows_staff}, languages
 * @var array|null  $structured_data  the page's schema.org JSON-LD
 * @var string|null $preview          'page' (a preview link) or 'design' (a design with sample texts), else null
 */
$faviconUrl = isset($logo['url']) && $logo['shape'] === 'S' ? $logo['url'] : assets_url('img/logo/logo.webp');
// one h1 a page: a hero section has its own headline, else the header's name is the page's h1
$hasHero     = array_filter($sections ?? [], static fn (array $section): bool => str_starts_with((string) ($section['view'] ?? ''), 'sections/hero')) !== [];
$siteNameTag = $hasHero ? 'span' : 'h1';
$description = trim((string) ($meta_description ?? ''));
$canonical   = current_url();
?>
<!DOCTYPE html>
<html lang="<?= esc($locale, 'attr') ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= esc($page_title) ?><?= $page_title !== $business_name ? ' | ' . esc($business_name) : '' ?></title>
    <?php if ($description !== ''): ?>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
    <meta property="og:description" content="<?= esc($description, 'attr') ?>">
    <?php endif ?>
    <?php if (trim((string) ($meta_keywords ?? '')) !== ''): ?>
    <meta name="keywords" content="<?= esc($meta_keywords, 'attr') ?>">
    <?php endif ?>
    <?php if ($preview !== null): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php else: ?>
        <link rel="canonical" href="<?= esc($canonical, 'attr') ?>">
    <?php endif ?>
    <!-- Link previews (Open Graph) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc($business_name, 'attr') ?>">
    <meta property="og:title" content="<?= esc($page_title, 'attr') ?>">
    <meta property="og:url" content="<?= esc($canonical, 'attr') ?>">
    <meta property="og:image" content="<?= esc($logo['url'] ?? assets_url('img/logo/logo.webp'), 'attr') ?>">
    <meta name="twitter:card" content="summary">
    <?php if ($preview === null && ! empty($structured_data)): ?>
    <!-- For search engines (schema.org) -->
    <script type="application/ld+json"><?= json_encode($structured_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif ?>
    <!-- Favicons -->
    <link href="<?= esc($faviconUrl, 'attr') ?>" rel="icon">
    <link href="<?= esc($faviconUrl, 'attr') ?>" rel="apple-touch-icon">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <?php if (isset($google_fonts_url)): ?>
        <link href="<?= esc($google_fonts_url, 'attr') ?>" rel="stylesheet">
    <?php elseif ('th' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wdth,wght@87.5,400..700&family=Sarabun:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@400;700&family=Noto+Serif+JP:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@400..700&family=Noto+Serif+TC:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-SG' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@400..700&family=Noto+Serif+SC:wght@400..700&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= assets_url('vendor/bootstrap5.3.8/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/bootstrap-icons1.13.1/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/aos/aos.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/swiper11.2.10/swiper-bundle.min.css') ?>" rel="stylesheet">
    <!-- Main CSS File -->
    <link href="<?= assets_url('themes/mart-sites/css/main.css') ?>" rel="stylesheet">
    <!-- the business's colours and typefaces, after main.css so they win over its defaults -->
    <style>
        :root {<?php foreach ($css['fonts'] as $key => $value): ?><?= $key . ': ' . $value ?>;<?php endforeach ?>}
        :root {<?php foreach ($css['colors'] as $key => $value): ?><?= $key . ': ' . $value ?>;<?php endforeach ?>}
    </style>

    <!-- =======================================================
    * Template Name: Forma
    * Template URL: https://bootstrapmade.com/forma-bootstrap-agency-template/
    * Updated: Nov 08 2025 with Bootstrap v5.3.8
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
</head>
<body>
<a href="#main" class="skip-link visually-hidden-focusable"><?= esc(lang('System.a11y.skip-to-content')) ?></a>
<?php if ($preview !== null): ?>
    <div class="alert alert-warning text-center rounded-0 mb-0 py-2 small" role="status"><?= esc(lang('Business.customized.preview-' . $preview)) ?></div>
<?php endif ?>
<?php if ($preview === null): // the business's own promotion ?>
    <?= view('partials/promotion') ?>
<?php endif ?>
<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="<?= esc($menu[0]['url'] ?? $system_home_url, 'attr') ?>" class="logo d-flex align-items-center">
            <?php if (isset($logo['url'])): ?>
                <img src="<?= esc($logo['url'], 'attr') ?>" alt=""><!-- the name beside it names the link -->
            <?php endif ?>
            <<?= $siteNameTag ?> class="sitename"><?= esc($business_name) ?></<?= $siteNameTag ?>>
        </a>
        <nav id="navmenu" class="navmenu" aria-label="<?= esc(lang('System.a11y.menu'), 'attr') ?>">
            <ul id="navmenu-list">
                <?php foreach ($menu as $item): ?>
                    <li><a href="<?= esc($item['url'], 'attr') ?>"<?= $item['current'] ? ' class="active" aria-current="page"' : '' ?>><?= esc($item['name']) ?></a></li>
                <?php endforeach ?>
                <li><a href="<?= esc($system_home_url, 'attr') ?>"><?= esc($system_home_name) ?></a></li>
            </ul>
            <button type="button" class="mobile-nav-toggle d-xl-none bi bi-list" aria-controls="navmenu-list" aria-label="<?= esc(lang('System.a11y.menu'), 'attr') ?>"></button>
        </nav>
    </div>
</header>
<main id="main" class="main" tabindex="-1">
    <?= $this->renderSection('content') ?>
</main>
<?php
// the business's footer, as _layout_otternova.php's: who it is, its pages, its shop and order pages, how to reach it,
// and its languages
helper(['html', 'list']); // formatPhoneNumber(), socialLinksOf(), listSupportedSubdivisions()
$footerBusiness = is_array($site['business'] ?? null) ? $site['business'] : [];
$footerHomeUrl  = $menu[0]['url'] ?? $system_home_url;
$footerSlugUrl  = static fn (string $path): string => locale_url(rawurlencode($business_slug) . '/' . $path);
$contact        = is_array($footerBusiness['contact'] ?? null) ? $footerBusiness['contact'] : [];
$contactValue   = static fn (string $key): string => trim((string) ($contact[$key] ?? ''));
$subdivision    = $contactValue('subdivision_code');
if ($subdivision !== '') {
    $subdivision = listSupportedSubdivisions((string) ($footerBusiness['country_code'] ?? ''))[$subdivision] ?? $subdivision;
}
$addressLines = array_values(array_filter([
    $contactValue('address_line_1'),
    $contactValue('address_line_2'),
    implode(' ', array_filter([$contactValue('city'), $subdivision, $contactValue('postal_code')], 'strlen')),
], 'strlen'));
$email   = $contactValue('email_address');
$phone   = $contactValue('phone_number');
$website = $contactValue('website');
if ($website !== '' && ! preg_match('#^https?://#i', $website)) {
    $website = 'https://' . $website;
}
$websiteLabel = preg_replace('#^https?://(www\.)?#i', '', rtrim($website, '/'));
$hasContact   = $email !== '' || $phone !== '' || $website !== '' || $addressLines !== [];
$slogan       = trim((string) ($footerBusiness['slogan'] ?? '')); // in the page's language; the description is not translated
$languages    = is_array($site['languages'] ?? null) ? $site['languages'] : [];
$socialLinks  = socialLinksOf($site);
?>
<footer id="footer" class="footer">
    <div class="footer-main">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-12">
                    <div class="footer-widget footer-about">
                        <a href="<?= esc($footerHomeUrl, 'attr') ?>" class="logo d-flex align-items-center gap-2">
                            <?php if (isset($logo['url']) && $logo['shape'] === 'S'): ?>
                                <img src="<?= esc($logo['url'], 'attr') ?>" alt="" class="footer-logo">
                            <?php endif ?>
                            <span class="sitename"><?= esc($business_name) ?></span>
                        </a>
                        <?php if ($slogan !== ''): ?>
                            <p class="footer-about-text"><?= esc($slogan) ?></p>
                        <?php endif ?>
                        <?php if ($socialLinks !== []): ?>
                            <nav class="social-icons mb-3" aria-label="<?= esc(lang('Business.footer.follow-us'), 'attr') ?>">
                                <?php foreach ($socialLinks as $socialLink): ?>
                                    <a href="<?= esc($socialLink['url'], 'attr') ?>" target="_blank" rel="noopener" title="<?= esc($socialLink['name'], 'attr') ?>"
                                       aria-label="<?= esc(lang('Business.footer.social-link', [$socialLink['name']]), 'attr') ?>"><i class="bi bi-<?= esc($socialLink['platform'], 'attr') ?>" aria-hidden="true"></i></a>
                                <?php endforeach ?>
                            </nav>
                        <?php endif ?>
                        <?php if (count($languages) > 1): ?>
                            <nav class="footer-languages" aria-label="<?= esc(lang('Business.footer.language'), 'attr') ?>">
                                <i class="bi bi-translate" aria-hidden="true"></i>
                                <?php foreach ($languages as $langRow): ?>
                                    <?php $isCurrent = ($langRow['code'] ?? '') === $locale; ?>
                                    <a href="<?= esc(locale_switch_url((string) ($langRow['code'] ?? '')), 'attr') ?>" lang="<?= esc($langRow['code'] ?? '', 'attr') ?>" hreflang="<?= esc($langRow['code'] ?? '', 'attr') ?>"<?= $isCurrent ? ' class="active" aria-current="true"' : '' ?>><?= esc($langRow['name'] ?? $langRow['code'] ?? '') ?></a>
                                <?php endforeach ?>
                            </nav>
                        <?php endif ?>
                    </div>
                </div>
                <?php if ($menu !== []): ?>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="footer-widget">
                            <h4><?= esc($business_name) ?></h4>
                            <ul class="footer-links">
                                <?php foreach ($menu as $item): ?>
                                    <li><a href="<?= esc($item['url'], 'attr') ?>"<?= $item['current'] ? ' aria-current="page"' : '' ?>><?= esc($item['name']) ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    </div>
                <?php endif ?>
                <div class="col-lg-2 col-md-4 col-6<?= $menu === [] ? ' offset-lg-2' : '' ?>">
                    <div class="footer-widget">
                        <h4><?= lang('Business.footer.shop') ?></h4>
                        <ul class="footer-links">
                            <li><a href="<?= esc($system_home_url, 'attr') ?>"><?= esc($system_home_name) ?></a></li>
                            <li><a href="<?= esc($footerSlugUrl('cart'), 'attr') ?>"><?= lang('Business.footer.cart') ?></a></li>
                            <?php if (! empty($footerBusiness['shows_staff'])): ?>
                                <li><a href="<?= esc($footerSlugUrl('staff'), 'attr') ?>"><?= lang('Business.staff-page.title') ?></a></li>
                            <?php endif ?>
                            <li><a href="<?= esc($footerSlugUrl('policies'), 'attr') ?>"><?= lang('Business.policies-page.title') ?></a></li>
                            <li><a href="<?= esc($footerSlugUrl('check-order-status'), 'attr') ?>"><?= lang('Business.order-status.title') ?></a></li>
                            <li><a href="<?= esc($footerSlugUrl('my-order-history'), 'attr') ?>"><?= lang('Business.order-history.title') ?></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="footer-widget footer-contact">
                        <h4><a href="<?= esc($footerSlugUrl('contact-us'), 'attr') ?>"><?= lang('Business.footer.contact-us') ?></a></h4>
                        <?php if (! $hasContact): ?>
                            <p class="text-muted small mb-0"><?= lang('Business.footer.no-contact') ?></p>
                        <?php endif ?>
                        <?php if ($addressLines !== []): ?>
                            <div class="contact-item">
                                <i class="bi bi-geo-alt"></i>
                                <address class="mb-0"><?= implode('<br>', array_map('esc', $addressLines)) ?></address>
                            </div>
                        <?php endif ?>
                        <?php if ($phone !== ''): ?>
                            <div class="contact-item">
                                <i class="bi bi-telephone"></i>
                                <a href="tel:<?= esc(preg_replace('/[^\d+]/', '', $phone), 'attr') ?>"><?= esc(formatPhoneNumber($phone)) ?></a>
                            </div>
                        <?php endif ?>
                        <?php if ($email !== ''): ?>
                            <div class="contact-item">
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a>
                            </div>
                        <?php endif ?>
                        <?php if ($website !== ''): ?>
                            <div class="contact-item">
                                <i class="bi bi-globe2"></i>
                                <a href="<?= esc($website, 'attr') ?>" target="_blank" rel="noopener"><?= esc($websiteLabel) ?></a>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <p class="copyright mb-0">© <?= date('Y') ?> <strong><?= esc($business_name) ?></strong>. <?= lang('Business.footer.rights') ?></p>
                <div class="legal-links">
                    <a href="<?= esc($footerSlugUrl('report'), 'attr') ?>" rel="nofollow"><?= lang('Business.report-page.report-business') ?></a>
                    <a href="<?= esc(locale_url(), 'attr') ?>" class="powered-by"><?= lang('Business.footer.powered-by', [lang('System.site-title')]) ?></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="<?= esc(lang('System.a11y.scroll-top'), 'attr') ?>"><i class="bi bi-arrow-up-short" aria-hidden="true"></i></a>
<!-- Preloader -->
<div id="preloader"></div>
<!-- Vendor JS Files -->
<script src="<?= assets_url('vendor/bootstrap5.3.8/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assets_url('vendor/php-email-form/validate.js') ?>"></script>
<script src="<?= assets_url('vendor/aos/aos.js') ?>"></script>
<script src="<?= assets_url('vendor/glightbox/js/glightbox.min.js') ?>"></script>
<script src="<?= assets_url('vendor/purecounter1.5.0/purecounter_vanilla.js') ?>"></script>
<script src="<?= assets_url('vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?= assets_url('vendor/isotope-layout3.0.6/isotope.pkgd.min.js') ?>"></script>
<script src="<?= assets_url('vendor/swiper11.2.10/swiper-bundle.min.js') ?>"></script>
<!-- Main JS File -->
<script src="<?= assets_url('themes/mart-sites/js/main.js') ?>"></script>
<?php if ($preview === null): ?>
<script><?= view('scripts/promotion', ['url' => locale_url('_/promotion/' . rawurlencode($business_slug))]) ?></script>
<?php endif ?>
</body>
</html>