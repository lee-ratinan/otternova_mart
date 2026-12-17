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
    <div class="main mart-home">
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
    </div>
<?= $this->endSection() ?>
