<?php

namespace helpers\Markdown;

/**
 * Addition to Markdown to allow including remote files.
 *
 * Usage:
 *
 *     {@include http://example.com/file.html}
 *     {@include escape http://example.com/file.html}
 *
 * Use the `escape` option to escape the included HTML content.
 *
 * This is a postprocessor, which means included content will not be parsed
 * as Markdown. It will be inserted as-is in the final HTML content.
 */
class IncludeFilePostprocessor implements MarkdownParserInterface
{
    /**
     * Anything matching:
     * - {@include <url>}
     * - {@include escape <url>}
     */
    const TAG_REGEX = '/\{@include( escape)? ([^\}]+)\}/';

    const MAX_REDIRECTS = 5;

    /**
     * @var MarkdownParserInterface
     */
    private $wrapped;

    public function __construct(MarkdownParserInterface $wrapped)
    {
        $this->wrapped = $wrapped;
    }

    public function parse($markdown)
    {
        $replacements = [];

        // We need to replace "{@include <url>}" tags with random unique IDs
        // else URLs are turned into <a> tags by the Markdown parser
        $markdown = $this->replaceTagsWithUniqueIds($markdown, $replacements);

        $document = $this->wrapped->parse($markdown);

        $document->htmlContent = $this->replaceUniqueIdsWithFileContent($document->htmlContent, $replacements);

        return $document;
    }

    private function replaceTagsWithUniqueIds($markdown, array &$replacements)
    {
        return preg_replace_callback(self::TAG_REGEX, function (array $matches) use (&$replacements) {
            $uniqueId = uniqid();
            $escape = ($matches[1] != null) ? true : false;
            $replacements[$uniqueId] = $this->getFileContent($matches[2], $escape);
            return $uniqueId;
        }, $markdown);
    }

    private function getFileContent($url, $escape)
    {
        if (DISABLE_INCLUDE) {
            return 'remote file inclusion disabled';
        }

        $content = $this->fetchUrl($url);
        if ($content === false) {
            return 'Error while retrieving ' . htmlentities($url);
        }

        $content = htmlspecialchars_decode(htmlentities($content));

        if ($escape) {
            $content = htmlspecialchars($content);
        }

        return $content;
    }

    /**
     * Fetches $url over http(s), refusing anything but a URL that resolves to a public IP
     * address (no file://, php://, phar://, ... scheme, and no private/reserved/loopback
     * target host), and re-validating every redirect hop the same way before following it.
     *
     * The IP that was validated is pinned for the actual connection (via CURLOPT_RESOLVE)
     * instead of being looked up again by the HTTP client, so a DNS answer that changes
     * between the check and the request (DNS rebinding) cannot bypass the restriction.
     */
    private function fetchUrl($url, $redirectsLeft = self::MAX_REDIRECTS)
    {
        if (!function_exists('curl_init')) {
            return false;
        }

        for ($i = 0; $i <= $redirectsLeft; $i++) {
            $parts = parse_url($url);
            $ip = $this->resolvePublicIp($parts);
            if ($ip === false) {
                return false;
            }

            $port = isset($parts['port']) ? $parts['port'] : (strtolower($parts['scheme']) === 'https' ? 443 : 80);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RESOLVE, [$parts['host'] . ':' . $port . ':' . $ip]);
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);

            $body = curl_exec($ch);
            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $location = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
            curl_close($ch);

            if ($body === false) {
                return false;
            }

            $isRedirect = in_array($statusCode, [301, 302, 303, 307, 308], true);
            if ($isRedirect && $location && parse_url($location, PHP_URL_SCHEME)) {
                $url = $location;
                continue;
            }

            return $isRedirect ? false : $body;
        }

        return false;
    }

    /**
     * Returns a public IP address $parts['host'] is allowed to resolve to, or false if the
     * scheme isn't http(s), the host doesn't resolve, or any of its IPs is private/reserved.
     */
    private function resolvePublicIp($parts)
    {
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        $scheme = strtolower($parts['scheme']);
        if ($scheme !== 'http' && $scheme !== 'https') {
            return false;
        }

        $host = $parts['host'];
        $ips = [$host];
        if (!filter_var($host, FILTER_VALIDATE_IP)) {
            $resolved = @gethostbynamel($host);
            if (empty($resolved)) {
                return false;
            }
            $ips = $resolved;
        }

        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return $ips[0];
    }

    private function replaceUniqueIdsWithFileContent($html, array $replacements)
    {
        return str_replace(array_keys($replacements), array_values($replacements), $html);
    }
}
