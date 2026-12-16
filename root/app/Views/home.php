<?php
/**
 * OtterNovaMart's own home page (Home::index()): who lands here is mostly a shop's customer who followed the
 * "Powered by" link, or lost the link to their order; now and then a business owner looking at the platform.
 * It says what the mart is, what customers can do at a shop, how to get back to an order, and where owners go.
 * Its look follows the OtterNova site's home page (dark picture hero, framed picture, icon cards) in the mart's own
 * colours; the pictures are the shared ones under LINK_ASSETS, described in
 * System.home.alt: change a picture and its text there, in every language.
 * No listing of shops yet: that waits for an API endpoint of the businesses that chose to be listed.
 *
 * @var string $locale
 * @var string $www_url    the OtterNova site, for business owners
 * @var string $client_url the OtterNova Client app, where they sign up
 */
$this->extend('_layout_otternova');
?>
<?= $this->section('content') ?>
    <style>
        .mart-home { --ink: #0a1828; --line: color-mix(in srgb, var(--default-color), transparent 86%); --soft: color-mix(in srgb, var(--accent-color), transparent 88%); }
        .mart-home h1, .mart-home h2, .mart-home h3 { text-wrap: balance; }
        .lang-th .mart-home h1, .lang-th .mart-home h2, .lang-th .mart-home h3 { text-wrap: wrap; } /* balancing splits Thai words */
        .lang-ko .mart-home { word-break: keep-all; }
        .mart-home .btn-main, .mart-home .btn-ghost, .mart-home .btn-secondary { display: inline-flex; align-items: center; gap: 10px; border-radius: 999px; padding: 14px 28px; font-weight: 600; }
        .mart-home .btn-main { background: var(--accent-color); color: var(--contrast-color); }
        .mart-home .btn-main:hover { background: color-mix(in srgb, var(--accent-color), #000 12%); color: var(--contrast-color); }
        .mart-home .btn-ghost, .mart-home .btn-secondary { color: #fff; background: transparent; border: 1px solid rgba(255, 255, 255, .28); }
        .mart-home .btn-ghost:hover, .mart-home .btn-secondary:hover { color: #fff; border-color: #fff; background: rgba(255, 255, 255, .08); }
        .mart-home .btn:focus-visible { outline: 3px solid color-mix(in srgb, var(--accent-color), #fff 45%); outline-offset: 3px; }

        /* hero: the OtterNova site's city picture under the mart's navy */
        .mart-home .hero { position: relative; isolation: isolate; display: flex; align-items: center; min-height: min(780px, calc(100svh - 72px)); padding: 72px 0 88px; background: var(--ink); color: rgba(255, 255, 255, .78); }
        .mart-home .hero-bg { position: absolute; inset: 0; z-index: -1; }
        .mart-home .hero-bg img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.6); }
        .mart-home .hero-bg::after { content: ""; position: absolute; inset: 0; background: radial-gradient(ellipse at 88% 90%, color-mix(in srgb, var(--accent-color), transparent 70%) 0%, transparent 50%), linear-gradient(100deg, rgba(10, 24, 40, .97) 0%, rgba(10, 24, 40, .88) 45%, rgba(10, 24, 40, .6) 100%); }
        .mart-home .hero-badge { display: inline-block; padding: 7px 16px; margin-bottom: 24px; border-radius: 999px; font-size: 14px; font-weight: 600; color: #fff; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .18); }
        .mart-home .hero h1 { font-size: clamp(38px, 5vw, 62px); font-weight: 700; line-height: 1.12; margin-bottom: 22px; color: #fff; }
        .mart-home .hero .lead { font-size: 18px; line-height: 1.7; max-width: 32em; margin-bottom: 36px; }
        .lang-th .mart-home .hero h1 { font-size: clamp(34px, 4.4vw, 54px); line-height: 1.35; }

        /* the hero's picture: shops, and what a customer does there */
        .mart-home .collage { position: relative; display: grid; grid-template-columns: 1.15fr 1fr; grid-template-rows: 1fr 1fr; gap: 16px; max-width: 520px; aspect-ratio: 1 / 1; margin-left: auto; }
        .mart-home .shot { position: relative; min-height: 0; border-radius: 22px; overflow: hidden; }
        .mart-home .shot.tall { grid-row: span 2; }
        .mart-home .shot img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 100%; }
        .mart-home .chip { display: flex; align-items: center; gap: 12px; padding: 10px 14px 10px 10px; border-radius: 16px; font-size: 13px; line-height: 1.4; color: rgba(255, 255, 255, .82); background: rgba(10, 24, 40, .78); border: 1px solid rgba(255, 255, 255, .16); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
        .mart-home .chip i { flex: 0 0 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 18px; color: #fff; background: var(--accent-color); }
        .mart-home .chip strong { display: block; font-family: var(--heading-font); font-size: 16px; font-weight: 500; color: #fff; }
        .mart-home .shot .chip { position: absolute; left: 12px; bottom: 12px; max-width: calc(100% - 24px); padding-right: 18px; }
        .mart-home .shot .chip.top { top: 12px; bottom: auto; } /* clear of the phone in the picture */
        .mart-home .collage > .chip { position: absolute; right: -12px; bottom: -30px; padding-right: 22px; color: var(--default-color); background: #fff; border-color: transparent; box-shadow: 0 20px 40px -16px rgba(0, 0, 0, .55); }
        .mart-home .collage > .chip strong { color: var(--heading-color); }

        .mart-home .section { padding: 104px 0; }
        .mart-home .section h2 { font-size: clamp(28px, 3.4vw, 42px); font-weight: 700; line-height: 1.2; margin-bottom: 16px; }
        .mart-home .section-lead { font-size: 18px; line-height: 1.7; max-width: 34em; margin: 0; }
        .lang-th .mart-home .section h2 { line-height: 1.4; }

        /* a picture on an offset frame, as on the OtterNova site */
        .mart-home .framed { position: relative; padding: 0 24px 24px 0; }
        .mart-home .framed::before { content: ""; position: absolute; inset: 24px 0 0 24px; border-radius: 24px; background: var(--soft); border: 2px solid color-mix(in srgb, var(--accent-color), transparent 50%); }
        .mart-home .framed img { position: relative; width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 24px; }

        .mart-home .offers { margin-top: 72px; }
        .mart-home .offer { height: 100%; padding: 30px 28px; border-radius: 20px; background: var(--surface-color); border: 1px solid var(--line); }
        .mart-home .offer i { display: grid; place-items: center; width: 56px; height: 56px; border-radius: 16px; font-size: 24px; background: var(--soft); color: var(--accent-color); }
        .mart-home .offer h3 { font-size: 22px; font-weight: 600; margin: 24px 0 10px; }
        .mart-home .offer p { margin: 0; line-height: 1.65; }

        .mart-home .steps { list-style: none; margin: 44px 0 0; padding: 0; }
        .mart-home .step { position: relative; display: flex; gap: 22px; padding-bottom: 34px; }
        .mart-home .step:last-child { padding-bottom: 0; }
        .mart-home .step:not(:last-child)::before { content: ""; position: absolute; left: 22px; top: 46px; bottom: 0; width: 2px; background: color-mix(in srgb, var(--accent-color), transparent 70%); }
        .mart-home .step .num { flex: 0 0 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; font-family: var(--heading-font); font-size: 18px; font-weight: 600; background: var(--heading-color); color: var(--contrast-color); }
        .mart-home .step h3 { font-size: 20px; font-weight: 600; margin: 10px 0 6px; }
        .mart-home .step p { margin: 0; line-height: 1.65; }
        .mart-home .order-note { border-radius: 24px; overflow: hidden; background: var(--surface-color); border: 1px solid var(--line); }
        .mart-home .order-note img { display: block; width: 100%; height: 260px; object-fit: cover; object-position: 50% 30%; }
        .mart-home .order-note div { padding: 28px; }
        .mart-home .order-note h3 { font-size: 22px; font-weight: 600; margin-bottom: 10px; }
        .mart-home .order-note p { margin: 0; line-height: 1.65; }

        .mart-home .owners { display: grid; grid-template-columns: 1fr 1fr; border-radius: 28px; overflow: hidden; background: var(--ink); color: rgba(255, 255, 255, .78); }
        .mart-home .owners-text { padding: 72px 56px; align-self: center; }
        .mart-home .owners h2 { color: #fff; }
        .mart-home .owners p { font-size: 18px; line-height: 1.7; margin-bottom: 32px; }
        .mart-home .owners-pic { position: relative; min-height: 260px; }
        .mart-home .owners-pic img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .mart-home .owners-pic::after { content: ""; position: absolute; inset: -1px; background: linear-gradient(90deg, var(--ink) 0%, transparent 40%); }

        @media (max-width: 991px) {
            .mart-home .hero { min-height: 0; padding: 56px 0 88px; }
            .mart-home .collage { margin-inline: auto; }
            .mart-home .collage > .chip { right: 12px; }
            .mart-home .section { padding: 72px 0; }
            .mart-home .offers { margin-top: 40px; }
            .mart-home .owners { grid-template-columns: 1fr; }
            .mart-home .owners-text { padding: 40px 28px; }
            .mart-home .owners-pic { order: -1; }
            .mart-home .owners-pic::after { background: linear-gradient(0deg, var(--ink) 0%, transparent 50%); }
        }
        @media (max-width: 575px) {
            .mart-home .hero { padding-bottom: 112px; }
            .mart-home .collage { gap: 10px; }
            .mart-home .collage > .chip { bottom: -60px; }
            .mart-home .shot { border-radius: 16px; }
            .mart-home .shot .chip { left: 8px; bottom: 8px; max-width: calc(100% - 16px); padding: 8px 14px; }
            .mart-home .shot .chip.top { top: 8px; bottom: auto; }
            .mart-home .shot .chip i { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .mart-home [data-aos] { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
    <main class="main mart-home">
        <!-- What the mart is -->
        <section id="hero" class="hero">
            <div class="hero-bg"><img src="<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>" alt="<?= esc(lang('System.home.alt.city'), 'attr') ?>" width="1920" height="1080"></div>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-duration="700" data-aos-once="true">
                        <span class="hero-badge"><?= lang('System.home.hero.eyebrow') ?></span>
                        <h1><?= lang('System.home.hero.title') ?></h1>
                        <p class="lead"><?= lang('System.home.hero.lead') ?></p>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <a href="#orders" class="btn btn-main"><?= lang('System.home.hero.find-order') ?></a>
                            <a href="#owners" class="btn btn-ghost"><?= lang('System.home.hero.for-owners') ?></a>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150" data-aos-once="true">
                        <div class="collage">
                            <div class="shot tall">
                                <img src="<?= assets_url('img/website/mart-hero-1.webp') ?>" alt="<?= esc(lang('System.home.alt.booked'), 'attr') ?>" width="600" height="1200">
                                <div class="chip top" aria-hidden="true"><i class="bi bi-people"></i><div><strong><?= lang('System.home.what.sessions.title') ?></strong></div></div>
                            </div>
                            <div class="shot">
                                <img src="<?= assets_url('img/website/mart-hero-2.webp') ?>" alt="<?= esc(lang('System.home.alt.arrival'), 'attr') ?>" width="600" height="600">
                                <div class="chip" aria-hidden="true"><i class="bi bi-calendar2-check"></i><div><strong><?= lang('System.home.stack.booking') ?></strong></div></div>
                            </div>
                            <div class="shot">
                                <img src="<?= assets_url('img/website/mart-hero-3.webp') ?>" alt="<?= esc(lang('System.home.alt.reception'), 'attr') ?>" width="600" height="600">
                            </div>
                            <div class="chip"><i class="bi bi-phone" aria-hidden="true"></i><div><strong><?= lang('System.home.stack.easy') ?></strong><span><?= lang('System.home.stack.easy-note') ?></span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- What a customer can do at a shop -->
        <section id="what" class="section light-background">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="framed" data-aos="fade-up" data-aos-once="true">
                            <img src="<?= assets_url('img/website/hero-solutions-1.webp') ?>" alt="<?= esc(lang('System.home.alt.friends'), 'attr') ?>" width="1024" height="1024" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <h2><?= lang('System.home.what.title') ?></h2>
                        <p class="section-lead"><?= lang('System.home.what.lead') ?></p>
                    </div>
                </div>
                <div class="row g-4 offers">
                    <?php foreach ([['bi-calendar2-check', 'appointments'], ['bi-people', 'sessions'], ['bi-bag', 'products']] as [$icon, $key]): ?>
                        <div class="col-md-4">
                            <div class="offer">
                                <i class="bi <?= $icon ?>" aria-hidden="true"></i>
                                <h3><?= lang('System.home.what.' . $key . '.title') ?></h3>
                                <p><?= lang('System.home.what.' . $key . '.text') ?></p>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </section>
        <!-- How to get back to an order: every order belongs to one shop, so the way back is through that shop -->
        <section id="orders" class="section">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-7 pe-lg-5">
                        <h2><?= lang('System.home.orders.title') ?></h2>
                        <p class="section-lead"><?= lang('System.home.orders.lead') ?></p>
                        <ol class="steps">
                            <?php foreach (['email', 'status', 'history'] as $n => $key): ?>
                                <li class="step">
                                    <div class="num" aria-hidden="true"><?= $n + 1 ?></div>
                                    <div>
                                        <h3><?= lang('System.home.orders.' . $key . '.title') ?></h3>
                                        <p><?= lang('System.home.orders.' . $key . '.text') ?></p>
                                    </div>
                                </li>
                            <?php endforeach ?>
                        </ol>
                    </div>
                    <div class="col-lg-5">
                        <div class="order-note" data-aos="fade-up" data-aos-once="true">
                            <img src="<?= assets_url('img/website/hero-solutions-2.webp') ?>" alt="<?= esc(lang('System.home.alt.team'), 'attr') ?>" width="1200" height="1200" loading="lazy">
                            <div>
                                <h3><?= lang('System.home.orders.help.title') ?></h3>
                                <p><?= lang('System.home.orders.help.text') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- For business owners: the OtterNova site is where they find out more -->
        <section id="owners" class="section pt-0">
            <div class="container">
                <div class="owners">
                    <div class="owners-text">
                        <h2><?= lang('System.home.owners.title') ?></h2>
                        <p><?= lang('System.home.owners.text') ?></p>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <a href="<?= esc($www_url, 'attr') ?>" class="btn btn-main"><?= lang('System.home.owners.cta') ?> <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                            <a href="<?= esc($client_url, 'attr') ?>" class="btn btn-secondary"><?= lang('System.home.owners.start') ?></a>
                        </div>
                    </div>
                    <div class="owners-pic"><img src="<?= assets_url('img/website/hero-about-us.webp') ?>" alt="<?= esc(lang('System.home.alt.owners'), 'attr') ?>" width="1200" height="800" loading="lazy"></div>
                </div>
            </div>
        </section>
    </main>
<?= $this->endSection() ?>
