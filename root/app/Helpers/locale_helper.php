<?php

if (! function_exists('locale_url')) {
    /**
     * URL of a page of the mart under a language, /{locale}/{path}: every link to one of our pages goes through this
     * @param string      $path   without the locale; '' for the mart's home page
     * @param string|null $locale null for the language of the page being shown
     */
    function locale_url(string $path = '', ?string $locale = null): string
    {
        return base_url(($locale ?? service('request')->getLocale()) . ($path === '' ? '' : '/' . $path));
    }
}

if (! function_exists('page_path')) {
    /** The path of the current page without its locale, for locale_url() */
    function page_path(): string
    {
        return preg_replace('#^(?:' . implode('|', config('App')->supportedLocales) . ')(?:/|$)#', '', uri_string());
    }
}

if (! function_exists('locale_switch_url')) {
    /** URL of the current page in another language, its query kept, for the language links */
    function locale_switch_url(string $locale): string
    {
        $query = http_build_query(service('request')->getGet() ?? []);

        return locale_url(page_path(), $locale) . ($query === '' ? '' : '?' . $query);
    }
}
