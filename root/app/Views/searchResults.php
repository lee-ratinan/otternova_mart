<?php
/**
 * The businesses found by the mart's search (Home::searchResults()): the search box in a banner that looks like the
 * home page's hero, then a card for each business, with its logo (or its initial), name, an 18+ badge when it is for
 * adults only, rating, and its first tags, the ones matching the search first; then the pages of results. Without a
 * search it asks for one, and it tells "nothing found" from "the search did not work".
 *
 * @var string     $search_query what was typed
 * @var array|null $results      v1/mart/search: query, businesses, total, page, per_page, pages; null without a search or when it failed
 * @var bool       $failed       the API could not be reached
 * @var callable   $page_url     int => the URL of that page of the results
 */
$this->extend('_layout_otternova');

$businesses = $results['businesses'] ?? [];
$words      = preg_split('/\s+/u', (string) ($results['query'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$fold       = static fn (string $s): string => mb_convert_case($s, MB_CASE_FOLD, 'UTF-8');
// a tag holding a word of the search: shown first, and marked
$matches = static function (string $tag) use ($words, $fold): bool {
    foreach ($words as $word) {
        if (str_contains($fold($tag), $word)) {
            return true;
        }
    }

    return false;
};
$page  = (int) ($results['page'] ?? 1);
$pages = (int) ($results['pages'] ?? 0);
// one or two shops fill the row, rather than leave most of it empty
$column  = [1 => 'col-12', 2 => 'col-md-6'][count($businesses)] ?? 'col-md-6 col-lg-4';
$maxTags = 4;
?>
<?= $this->section('content') ?>
    <div class="search-banner">
        <div class="banner-bg" aria-hidden="true"><img src="<?= assets_url('img/website/hero-img.webp') ?>" alt="" width="1920" height="1080"></div>
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?= esc(locale_url(), 'attr') ?>"><?= lang('System.page.home') ?></a></li>
                    <li class="current"><?= lang('System.page.search') ?></li>
                </ol>
            </nav>
            <h1><?= $search_query === '' ? lang('System.page.search') : esc(lang('System.search.title-for', [$search_query])) ?></h1>
            <?php if ($businesses !== []): ?>
                <p class="found"><?= esc(lang('System.search.count', [(int) $results['total']])) ?></p>
            <?php endif ?>
            <form action="<?= esc(locale_url('search'), 'attr') ?>" method="get" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="q" value="<?= esc($search_query, 'attr') ?>" maxlength="100" required
                       placeholder="<?= esc(lang('System.search.placeholder'), 'attr') ?>" aria-label="<?= esc(lang('System.search.label'), 'attr') ?>">
                <button type="submit"><?= lang('System.search.submit') ?></button>
            </form>
        </div>
    </div>
    <section id="search-results" class="search-results section">
        <div class="container">
            <?php if ($search_query === '' || $failed || $businesses === []): ?>
                <div class="empty-state">
                    <img src="<?= assets_url('img/otternova-greeting.webp') ?>" alt="" width="1024" height="1024">
                    <?php if ($failed): ?>
                        <h2><?= lang('System.search.failed') ?></h2>
                    <?php elseif ($search_query === ''): ?>
                        <h2><?= lang('System.search.prompt') ?></h2>
                        <p><?= lang('System.search.prompt-help') ?></p>
                    <?php else: ?>
                        <h2><?= esc(lang('System.search.none', [$search_query])) ?></h2>
                        <p><?= lang('System.search.none-help') ?></p>
                    <?php endif ?>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($businesses as $business): ?>
                        <?php
                        $tags = (array) ($business['tags'] ?? []);
                        usort($tags, static fn (string $a, string $b): int => $matches($b) <=> $matches($a)); // stable: the API's order otherwise
                        $logoUrl = (string) ($business['logo']['url'] ?? '');
                        $about   = trim((string) ($business['description'] ?? ''));
                        $count   = (int) ($business['rating']['count'] ?? 0);
                        ?>
                        <div class="<?= $column ?>">
                            <a class="result-card" href="<?= esc(locale_url(rawurlencode((string) $business['slug'])), 'attr') ?>">
                                <span class="result-logo" aria-hidden="true">
                                    <?php if (preg_match('#^https?://#i', $logoUrl)): ?>
                                        <img src="<?= esc($logoUrl, 'attr') ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <?= esc(mb_strtoupper(mb_substr((string) $business['name'], 0, 1))) ?>
                                    <?php endif ?>
                                </span>
                                <div class="result-body">
                                    <div class="result-head">
                                        <h2 class="result-name"><?= esc((string) $business['name']) ?></h2>
                                        <?php if (! empty($business['age_restricted'])): ?>
                                            <span class="badge-adults" title="<?= esc(lang('System.search.adults-only'), 'attr') ?>">18+</span>
                                        <?php endif ?>
                                        <i class="bi bi-arrow-right result-arrow" aria-hidden="true"></i>
                                    </div>
                                    <?php if ($count > 0): ?>
                                        <span class="result-rating"><i class="bi bi-star-fill" aria-hidden="true"></i> <?= esc((string) $business['rating']['average']) ?>
                                            <?= esc(lang('System.search.reviews', [$count])) ?></span>
                                    <?php endif ?>
                                    <?php if ($about !== ''): ?>
                                        <span class="result-about"><?= esc(mb_strimwidth($about, 0, 140, '…')) ?></span>
                                    <?php endif ?>
                                    <?php if ($tags !== []): ?>
                                        <span class="result-tags">
                                            <?php foreach (array_slice($tags, 0, $maxTags) as $tag): ?>
                                                <span<?= $matches($tag) ? ' class="match"' : '' ?>><?= esc($tag) ?></span>
                                            <?php endforeach ?>
                                            <?php if (count($tags) > $maxTags): ?>
                                                <span class="more">+<?= count($tags) - $maxTags ?></span>
                                            <?php endif ?>
                                        </span>
                                    <?php endif ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php if ($pages > 1): ?>
                    <nav class="mt-5" aria-label="<?= esc(lang('System.search.pages'), 'attr') ?>">
                        <ul class="pagination justify-content-center flex-wrap">
                            <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                                <a class="page-link" href="<?= esc($page_url(max(1, $page - 1)), 'attr') ?>" aria-label="<?= esc(lang('System.search.previous'), 'attr') ?>"><i class="bi bi-chevron-left"></i></a>
                            </li>
                            <?php for ($n = max(1, $page - 2); $n <= min($pages, $page + 2); $n++): ?>
                                <li class="page-item<?= $n === $page ? ' active' : '' ?>">
                                    <a class="page-link" href="<?= esc($page_url($n), 'attr') ?>"<?= $n === $page ? ' aria-current="page"' : '' ?>><?= $n ?></a>
                                </li>
                            <?php endfor ?>
                            <li class="page-item<?= $page >= $pages ? ' disabled' : '' ?>">
                                <a class="page-link" href="<?= esc($page_url(min($pages, $page + 1)), 'attr') ?>" aria-label="<?= esc(lang('System.search.next'), 'attr') ?>"><i class="bi bi-chevron-right"></i></a>
                            </li>
                        </ul>
                    </nav>
                <?php endif ?>
            <?php endif ?>
        </div>
    </section>
<?= $this->endSection() ?>
