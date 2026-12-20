<?php
/**
 * Policies (Business::policies()): who the business is for, tips, the service charge and, when it has services to
 * book, online booking, cancellation, and the late cancellation and no-show fees
 *
 * @var array        $site
 * @var list<array>  $breadcrumbs Business::breadcrumbs()
 * @var list<array{id: string, icon: string, title: string, lines: list<string>, contact: bool}> $policies
 * @var string       $contact_url
 */
$this->extend('_layout_otternova');
?>
<?= $this->section('content') ?>
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0"><?= lang('Business.policies-page.title') ?></h1>
            <?= view('section_parts/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
        </div>
    </div>
    <?php // .contact-us: the theme's card with an icon beside each item ?>
    <section id="policies" class="contact-us section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="reach-card">
                        <p class="mb-3"><?= esc(lang('Business.policies-page.intro', [$site['business']['name']])) ?></p>
                        <?php foreach ($policies as $policy): ?>
                            <div class="reach-item" id="<?= esc($policy['id'], 'attr') ?>">
                                <span class="icon"><i class="bi <?= esc($policy['icon'], 'attr') ?>" aria-hidden="true"></i></span>
                                <div>
                                    <h2 class="h5 mb-1"><?= esc($policy['title']) ?></h2>
                                    <?php foreach ($policy['lines'] as $line): ?>
                                        <p class="mb-1"><?= esc($line) ?></p>
                                    <?php endforeach ?>
                                    <?php if ($policy['contact']): ?>
                                        <p class="mb-1"><a class="text-decoration-underline" href="<?= esc($contact_url, 'attr') ?>"><?= lang('Business.policies-page.cancel-contact') ?></a></p>
                                    <?php endif ?>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
