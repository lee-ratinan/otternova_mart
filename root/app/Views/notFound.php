<?php
/**
 * The "page not found" page (Home::notFound(), sent with 404): a picture, that the page is not there, and the ways
 * back to the mart's home page and its search
 */
$this->extend('_layout_otternova');
?>
<?= $this->section('content') ?>
    <section class="section">
        <div class="container text-center py-5 not-found">
            <div class="row justify-content-center">
                <div class="col-8 col-sm-6 col-md-5 col-lg-4">
                    <img src="<?= esc(assets_url('/img/website/not-found.webp'), 'attr') ?>" alt="" class="img-fluid not-found-image">
                </div>
            </div>
            <h1 class="h2 mt-4"><?= esc(lang('System.not-found.heading')) ?></h1>
            <p class="mt-3"><?= esc(lang('System.not-found.text')) ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a class="btn btn-primary" href="<?= esc(locale_url(), 'attr') ?>"><i class="bi bi-house" aria-hidden="true"></i> <?= esc(lang('System.not-found.home')) ?></a>
                <a class="btn btn-outline-secondary" href="<?= esc(locale_url('search'), 'attr') ?>"><i class="bi bi-search" aria-hidden="true"></i> <?= esc(lang('System.not-found.search')) ?></a>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
