<?php
/**
 * Our staff (Business::staff()): the people the business shows on its pages, each with their picture (or initials),
 * name, the public attributes the business keeps of them, the languages they speak, their bio, where they work (when
 * the business has more than one place) and the customers they do not serve
 *
 * @var array  $site
 * @var list<array> $breadcrumbs Business::breadcrumbs()
 * @var bool   $many_stores
 * @var list<array{name: string, initials: string, avatar_url: string|null, bio: string|null, attributes: list<array{name: string, values: list<string>}>,
 *      languages: list<array{name: string, level: string}>, restrictions: list<string>, stores: list<string>}> $people
 */
$this->extend('_layout_otternova');

$business = $site['business'];
?>
<?= $this->section('content') ?>
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0"><?= lang('Business.staff-page.title') ?></h1>
            <?= view('section_parts/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
        </div>
    </div>
    <section id="staff" class="staff-list section">
        <div class="container">
            <p class="lead-in"><?= lang('Business.staff-page.intro') ?></p>
            <div class="row g-4 justify-content-center">
                <?php foreach ($people as $person): ?>
                    <div class="col-xl-4 col-md-6">
                        <article class="person">
                            <div class="person-head">
                                <?php if ($person['avatar_url']): ?>
                                    <img src="<?= esc($person['avatar_url'], 'attr') ?>" alt="<?= esc($person['name'], 'attr') ?>" class="avatar" loading="lazy">
                                <?php else: ?>
                                    <div class="avatar initials" aria-hidden="true"><?= esc($person['initials']) ?></div>
                                <?php endif ?>
                                <h3><?= esc($person['name']) ?></h3>
                            </div>
                            <?php if ($person['attributes'] !== [] || $person['languages'] !== [] || ($many_stores && $person['stores'] !== [])): ?>
                                <dl class="facts">
                                    <?php foreach ($person['attributes'] as $attribute): ?>
                                        <dt><?= esc($attribute['name']) ?></dt>
                                        <dd class="tags justify-content-start mt-1">
                                            <?php foreach ($attribute['values'] as $value): ?>
                                                <span class="tag"><?= esc($value) ?></span>
                                            <?php endforeach ?>
                                        </dd>
                                    <?php endforeach ?>
                                    <?php if ($person['languages'] !== []): ?>
                                        <dt><?= lang('Business.staff-page.speaks') ?></dt>
                                        <dd><?= implode(', ', array_map(static fn (array $l): string => esc($l['name']) . ' <span class="level">(' . esc($l['level']) . ')</span>', $person['languages'])) ?></dd>
                                    <?php endif ?>
                                    <?php if ($many_stores && $person['stores'] !== []): ?>
                                        <dt><?= lang('Business.staff-page.works-at') ?></dt>
                                        <dd><?= esc(implode(', ', $person['stores'])) ?></dd>
                                    <?php endif ?>
                                </dl>
                            <?php endif ?>
                            <?php if ($person['bio']): ?>
                                <p class="bio"><?= esc($person['bio']) ?></p>
                            <?php endif ?>
                            <?php if ($person['restrictions'] !== []): ?>
                                <div class="note">
                                    <strong><i class="bi bi-info-circle"></i> <?= lang('Business.slots.restrictions') ?></strong>
                                    <ul>
                                        <?php foreach ($person['restrictions'] as $line): ?>
                                            <li><?= esc($line) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>
                        </article>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
