<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{

    /**
     * An address without a language: on to the same page under one, the ?hl= of an old link, else the browser's
     * (Accept-Language, else the default). A locale in the wrong case (/en-us/...) is put right.
     * @return RedirectResponse
     */
    public function toLocale(): RedirectResponse
    {
        $supported = config('App')->supportedLocales;
        $supported = array_combine(array_map('strtolower', $supported), $supported);
        $path      = uri_string();
        $query     = $this->request->getGet() ?? [];
        $picked    = is_string($query['hl'] ?? null) ? $supported[strtolower($query['hl'])] ?? null : null;
        unset($query['hl']);

        $parts = explode('/', $path, 2);
        if (isset($supported[strtolower($parts[0])])) {
            $picked = $supported[strtolower($parts[0])];
            $path   = $parts[1] ?? '';
        }

        // a 302, and no-store as the framework's responses are: where it goes depends on the visitor
        return redirect()->to(locale_url($path, $picked) . ($query === [] ? '' : '?' . http_build_query($query)));
    }

    /**
     * The <meta> description and keywords of the mart's own pages, the same on each, in the page's language
     * @return array{meta_description: string, meta_keywords: string}
     */
    private function defaultMeta(): array
    {
        return [
            'meta_description' => lang('System.home.meta-description'),
            'meta_keywords'    => lang('System.home.meta-keywords'),
        ];
    }

    /**
     * OtterNovaMart's own home page: what the mart is, what customers can do at a shop, how to get back to an
     * order, and a link to the OtterNova site for business owners
     * TODO: a list of featured shops, once the API can list the businesses
     * @return string
     */
    public function index(): string
    {
        $locale = $this->request->getLocale();
        $data   = $this->defaultMeta() + [
            'locale'           => $locale,
            'slug'             => 'home',
            'css'              => listDefaultThemeVariables($locale),
            'www_url'          => getenv('LINK_WWW') ?: 'https://otternova.com/',
            'client_url'       => getenv('LINK_CLIENT') ?: 'https://client.otternova.com/',
        ];
        return view('home', $data);
    }

    /**
     * The "page not found" page, for any page that is not there (a mistyped address, a business that does not
     * exist): CodeIgniter sends it with 404 in place of its own error page (Config\Routing::$override404)
     * @param string|null $message why it was not found, from the PageNotFoundException (not shown)
     * @return string
     */
    public function notFound(?string $message = null): string
    {
        $this->response->setStatusCode(404);
        $locale = $this->request->getLocale();
        return view('notFound', $this->defaultMeta() + [
            'locale'  => $locale,
            'slug'    => 'not-found',
            'css'     => listDefaultThemeVariables($locale),
            'noindex' => true,
        ]);
    }

    /**
     * The businesses found for /search?q=...&page=..., by name (in any language it is named in) or by tag, from
     * LINK_INTERNAL_API v1/mart/search, best matches first, a page at a time. With no q the page asks for one; when
     * the API cannot be reached it says so, rather than that nothing was found.
     * @return string
     */
    public function searchResults(): string
    {
        $locale = $this->request->getLocale();
        $q      = $this->request->getGet('q');
        $q      = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $page   = filter_var($this->request->getGet('page'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;

        $results = null;
        $failed  = false;
        if ($q !== '') {
            [$code, $body] = $this->fetchApi('v1/mart/search', ['q' => $q, 'lang' => $locale, 'page' => $page]);
            if ($code === 200 && is_array($body['data'] ?? null)) {
                $results = $body['data'];
            } else {
                $failed = true;
            }
        }

        return view('searchResults', $this->defaultMeta() + [
            'locale'           => $locale,
            'slug'             => 'search',
            'css'              => listDefaultThemeVariables($locale),
            'page_title'       => $q === '' ? lang('System.page.search') : lang('System.search.title-for', [$q]),
            'noindex'          => true, // search results are not pages for search engines
            'search_query'     => $q,
            'results'          => $results,
            'failed'           => $failed,
            'page_url'         => static fn (int $n): string => locale_url('search') . '?' . http_build_query(['q' => $q] + ($n > 1 ? ['page' => $n] : [])),
        ]);
    }

    /**
     * GET _/announcements: OtterNova's announcements to the customers shown now, from LINK_INTERNAL_API
     * v1/mart/announcements in the page's language, for partials/announcement_line;
     * {announcements: [{public_id, message, link_url}]}, none when the API cannot be reached
     * @return ResponseInterface
     */
    public function announcements(): ResponseInterface
    {
        [$code, $body] = $this->fetchApi('v1/mart/announcements', ['lang' => $this->request->getLocale()]);
        $live = [];
        if ($code === 200 && is_array($body['data']['announcements'] ?? null)) {
            foreach ($body['data']['announcements'] as $row) {
                $live[] = [
                    'public_id' => (string) ($row['public_id'] ?? ''),
                    'message'   => (string) ($row['message'] ?? ''),
                    'link_url'  => (string) ($row['link_url'] ?? ''),
                ];
            }
        }

        return $this->response->setJSON(['announcements' => $live])->setHeader('Cache-Control', 'no-store');
    }

    /**
     * GET _/promotion/{business}: the promotion the business's pages show now, from LINK_INTERNAL_API v1/mart/promotion
     * in the page's language, for partials/promotion; {promotion: {public_id, line, link_url, image_url, ends_at} or
     * null}, null when the API cannot be reached. Under _/ so no business slug clashes with it.
     * @param string $businessSlug
     * @return ResponseInterface
     */
    public function promotion(string $businessSlug): ResponseInterface
    {
        [$code, $body] = $this->fetchApi('v1/mart/promotion', ['business_slug' => $businessSlug, 'lang' => $this->request->getLocale()]);
        $row       = $code === 200 && is_array($body['data']['promotion'] ?? null) ? $body['data']['promotion'] : null;
        $https     = static fn (mixed $url): string => is_string($url) && preg_match('#^https?://#i', $url) === 1 ? $url : '';
        $promotion = $row === null ? null : [
            'public_id' => (string) ($row['public_id'] ?? ''),
            'line'      => (string) ($row['line'] ?? ''),
            'link_url'  => is_string($row['link_url'] ?? null) && preg_match('#^https://#i', $row['link_url']) === 1 ? $row['link_url'] : '',
            'image_url' => $https($row['image_url'] ?? null),
            'ends_at'   => (string) ($row['ends_at'] ?? ''),
        ];

        return $this->response->setJSON(['promotion' => $promotion])->setHeader('Cache-Control', 'no-store');
    }

    /**
     * Terms of Service page: the marketplace's version in effect, or the earlier one named by $label
     * (/terms-of-service/v/2025-12-01)
     * @param string $label
     * @return string
     */
    public function termsOfService(string $label = ''): string
    {
        return $this->legalPage('T', 'terms-of-service', $label);
    }

    /**
     * Privacy policy page: the marketplace's version in effect, or the earlier one named by $label
     * @param string $label
     * @return string
     */
    public function privacyPolicy(string $label = ''): string
    {
        return $this->legalPage('P', 'privacy-policy', $label);
    }

    /**
     * A Terms of Service or Privacy Policy page of the marketplace (audience M), from LINK_INTERNAL_API
     * v1/legal/document: one version in the customer's language where it has one, cut into its sections, and every
     * version that was in effect. A label the API does not know is not found; when the API cannot be reached the
     * page says so and links to the OtterNova site's copy.
     * @param string $type  T or P
     * @param string $slug  terms-of-service or privacy-policy
     * @param string $label '' for the version in effect
     * @return string
     */
    private function legalPage(string $type, string $slug, string $label): string
    {
        $locale = $this->request->getLocale();
        [$code, $body] = $this->fetchApi('v1/legal/document', array_filter(['type' => $type, 'label' => $label, 'audience' => 'M'], 'strlen'));
        if ($code === 404 && $label !== '') {
            throw PageNotFoundException::forPageNotFound();
        }
        $document = $code === 200 && is_array($body['data']['document'] ?? null) ? $body['data']['document'] : null;
        $versions = $document === null ? [] : (array) ($body['data']['versions'] ?? []);
        if ($document === null) {
            log_message('error', 'Legal document ' . $type . ' not loaded: HTTP ' . $code);
        }

        return view('legalDocument', $this->defaultMeta() + [
            'locale'   => $locale,
            'slug'     => $slug,
            'css'      => listDefaultThemeVariables($locale),
            'document' => $document,
            'sections' => $document === null ? [] : self::legalSections((string) ($document['body'] ?? '')),
            'versions' => $versions,
            'www_url'  => rtrim((string) (getenv('LINK_WWW') ?: 'https://otternova.com/'), '/') . '/' . $slug,
        ]);
    }

    /**
     * A document's Markdown cut at its "## " headings, each a card of the page: the text before the first heading
     * comes first, with no heading. A heading's own number ("## 3. Payments") is left out, as the card numbers itself.
     * @param string $markdown
     * @return list<array{heading: string|null, body: string}>
     */
    public static function legalSections(string $markdown): array
    {
        $sections = [['heading' => null, 'body' => '']];
        $fenced   = false;
        foreach (preg_split('/\r\n|\n|\r/', $markdown) as $line) {
            if (preg_match('/^\s*(```|~~~)/', $line)) {
                $fenced = ! $fenced;
            }
            if (! $fenced && preg_match('/^##\s+(.+?)\s*#*\s*$/', $line, $match)) {
                $sections[] = ['heading' => preg_replace('/^\d+[.)]\s+/', '', $match[1]), 'body' => ''];
                continue;
            }
            $sections[count($sections) - 1]['body'] .= $line . "\n";
        }
        foreach ($sections as $i => $section) {
            $sections[$i]['body'] = trim($section['body']);
        }

        return array_values(array_filter($sections, static fn (array $s): bool => $s['heading'] !== null || $s['body'] !== ''));
    }
}
