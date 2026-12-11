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
    <style>
        /* banner: the home page's hero, shorter */
        .search-banner { position: relative; isolation: isolate; overflow: clip; padding: 44px 0 56px; background: #0a1828; color: rgba(255, 255, 255, .78); }
        .search-banner .banner-bg { position: absolute; inset: 0; z-index: -1; }
        .search-banner .banner-bg img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.6); }
        .search-banner .banner-bg::after { content: ""; position: absolute; inset: 0; background: radial-gradient(ellipse at 88% 90%, color-mix(in srgb, var(--accent-color), transparent 70%) 0%, transparent 50%), linear-gradient(100deg, rgba(10, 24, 40, .97) 0%, rgba(10, 24, 40, .88) 45%, rgba(10, 24, 40, .6) 100%); }
        .search-banner ol { display: flex; flex-wrap: wrap; gap: 10px; list-style: none; margin: 0 0 18px; padding: 0; font-size: 14px; }
        .search-banner li + li::before { content: "/"; padding-right: 10px; color: rgba(255, 255, 255, .4); }
        .search-banner li a { color: #fff; text-decoration: underline; text-underline-offset: 3px; }
        .search-banner h1 { font-size: clamp(28px, 4vw, 44px); font-weight: 700; line-height: 1.2; margin: 0; color: #fff; overflow-wrap: anywhere; text-wrap: balance; }
        .lang-th .search-banner h1 { line-height: 1.4; text-wrap: wrap; } /* balancing splits Thai words */
        .search-banner .found { margin: 8px 0 0; font-size: 17px; }
        .search-banner form { display: flex; align-items: center; max-width: 640px; margin-top: 26px; padding: 6px; border-radius: 999px; background: #fff; }
        .search-banner form:focus-within { box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent-color), transparent 45%); }
        .search-banner form > i { padding-left: 16px; color: var(--default-color); }
        .search-banner input { flex: 1; min-width: 0; padding: 10px 12px; border: 0; background: transparent; color: var(--heading-color); outline: none; }
        .search-banner button { flex: none; border: 0; border-radius: 999px; padding: 12px 26px; font-weight: 600; background: var(--accent-color); color: var(--contrast-color); }
        .search-banner button:hover { background: color-mix(in srgb, var(--accent-color), #000 12%); }
        .search-banner button:focus-visible { outline: 3px solid var(--heading-color); outline-offset: -5px; }
        @media (max-width: 575px) {
            .search-banner { padding: 32px 0 40px; }
            .search-banner button { padding: 12px 18px; }
        }

        .search-results .result-card { display: flex; gap: 20px; height: 100%; padding: 24px; border-radius: 20px; background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--default-color), transparent 86%); color: var(--default-color); transition: border-color .2s ease, box-shadow .2s ease; }
        .search-results .result-card:hover { color: var(--default-color); border-color: color-mix(in srgb, var(--accent-color), transparent 45%); box-shadow: 0 20px 40px -28px var(--accent-color); }
        .search-results .result-card:focus-visible { outline: 3px solid var(--accent-color); outline-offset: 3px; }
        .search-results .result-logo { flex: 0 0 84px; height: 84px; border-radius: 18px; overflow: hidden; display: grid; place-items: center; font-family: var(--heading-font); font-size: 34px; font-weight: 600; background: color-mix(in srgb, var(--accent-color), transparent 88%); color: var(--accent-color); }
        .search-results .result-logo img { width: 100%; height: 100%; object-fit: contain; }
        .search-results .result-body { flex: 1; min-width: 0; }
        .search-results .result-head { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px; }
        .search-results .result-name { font-size: 20px; font-weight: 600; line-height: 1.35; margin: 0; overflow-wrap: anywhere; }
        .search-results .badge-adults { flex: none; margin-top: 3px; padding: 1px 8px; border-radius: 999px; font-size: 13px; font-weight: 600; background: color-mix(in srgb, #dc3545, transparent 88%); color: #b02a37; }
        .search-results .result-arrow { margin-left: auto; line-height: 1.35; font-size: 18px; color: var(--accent-color); }
        .search-results .result-rating { display: block; font-size: 14px; margin-bottom: 8px; }
        .search-results .result-rating i { color: #f5b301; }
        .search-results .result-about { display: block; font-size: 15px; line-height: 1.6; margin-bottom: 12px; }
        .search-results .result-tags { display: flex; flex-wrap: wrap; gap: 6px; }
        .search-results .result-tags span { font-size: 13px; padding: 2px 11px; border-radius: 999px; border: 1px solid color-mix(in srgb, var(--default-color), transparent 80%); }
        .search-results .result-tags .match { background: color-mix(in srgb, var(--accent-color), transparent 85%); border-color: transparent; color: var(--heading-color); }
        .search-results .result-tags .more { border-color: transparent; padding-inline: 4px; }

        .search-results .empty-state { max-width: 560px; margin: 0 auto; text-align: center; }
        .search-results .empty-state img { width: 190px; height: 190px; border-radius: 50%; object-fit: cover; margin-bottom: 26px; border: 6px solid color-mix(in srgb, var(--accent-color), transparent 85%); }
        .search-results .empty-state h2 { font-size: 28px; font-weight: 700; overflow-wrap: anywhere; }
        .search-results .empty-state p { font-size: 17px; margin: 0; }

        .search-results .pagination { gap: 8px; }
        .search-results .pagination .page-item .page-link { display: grid; place-items: center; min-width: 44px; height: 44px; padding: 0 12px; border-radius: 999px; font-weight: 600; color: var(--heading-color); background: transparent; border: 1px solid color-mix(in srgb, var(--default-color), transparent 80%); }
        .search-results .pagination .page-item .page-link:hover { border-color: var(--accent-color); color: var(--heading-color); }
        .search-results .pagination .page-item .page-link:focus-visible { box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent-color), transparent 60%); }
        .search-results .pagination .page-item.active .page-link { background: var(--accent-color); border-color: var(--accent-color); color: var(--contrast-color); }
        .search-results .pagination .page-item.disabled .page-link { opacity: .4; }
        @media (max-width: 575px) {
            .search-results .result-card { gap: 16px; padding: 18px; }
            .search-results .result-logo { flex-basis: 64px; height: 64px; border-radius: 14px; font-size: 26px; }
        }
    </style>
    <div class="search-banner">
        <div class="banner-bg" aria-hidden="true"><img src="<?= assets_url('img/website/hero-img.webp') ?>" alt="" width="1920" height="1080"></div>
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?= esc(base_url(), 'attr') ?>"><?= lang('System.page.home') ?></a></li>
                    <li class="current"><?= lang('System.page.search') ?></li>
                </ol>
            </nav>
            <h1><?= $search_query === '' ? lang('System.page.search') : esc(lang('System.search.title-for', [$search_query])) ?></h1>
            <?php if ($businesses !== []): ?>
                <p class="found"><?= esc(lang('System.search.count', [(int) $results['total']])) ?></p>
            <?php endif ?>
            <form action="<?= esc(base_url('search'), 'attr') ?>" method="get" role="search">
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
                            <a class="result-card" href="<?= esc(base_url(rawurlencode((string) $business['slug'])), 'attr') ?>">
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
