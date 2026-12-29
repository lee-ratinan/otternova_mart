<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * The security headers of every page (OWASP Secure Headers): no framing by other sites (clickjacking), no MIME
 * sniffing, a referrer of the origin only to other sites, and no camera, microphone or location for any page.
 *
 * A design preview (/{locale}/{business}/design-preview/{code}) is framed by the Client app (LINK_CLIENT), so that one may be
 * framed by it too. A header a controller set itself (noStore()'s Referrer-Policy) is kept.
 */
class SecurityHeaders implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $framers = "'self'";
        if (preg_match('#^[^/]+/[^/]+/design-preview/[^/]+$#', trim($request->getUri()->getPath(), '/')) === 1) {
            $client = self::origin((string) getenv('LINK_CLIENT'));
            if ($client !== null) {
                $framers .= ' ' . $client;
            }
        } else {
            self::setDefault($response, 'X-Frame-Options', 'SAMEORIGIN');
        }

        self::setDefault($response, 'Content-Security-Policy', 'frame-ancestors ' . $framers);
        self::setDefault($response, 'X-Content-Type-Options', 'nosniff');
        self::setDefault($response, 'Referrer-Policy', 'strict-origin-when-cross-origin');
        self::setDefault($response, 'Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }

    /** scheme://host[:port] of an http(s) URL, or null */
    public static function origin(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || ($parts['host'] ?? '') === '') {
            return null;
        }

        return strtolower($parts['scheme']) . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }

    private static function setDefault(ResponseInterface $response, string $name, string $value): void
    {
        if (! $response->hasHeader($name)) {
            $response->setHeader($name, $value);
        }
    }
}
