<?php

namespace tests\Markdown;

use helpers\Markdown\IncludeFilePostprocessor;

class IncludeFilePostprocessorTest extends \PHPUnit_Framework_TestCase
{
    /**
     * @test
     * @dataProvider getDisallowedUrls
     */
    public function resolvePublicIp_should_reject_non_public_http_urls($url)
    {
        $this->assertFalse($this->resolvePublicIp($url));
    }

    public function getDisallowedUrls()
    {
        return [
            'local file scheme' => ['file:///etc/passwd'],
            'php wrapper scheme' => ['php://filter/resource=/etc/passwd'],
            'phar scheme' => ['phar:///tmp/evil.phar/file.html'],
            'no scheme at all' => ['/etc/passwd'],
            'loopback IP' => ['http://127.0.0.1/secret'],
            'private RFC1918 IP' => ['http://10.0.0.1/secret'],
            'link-local / cloud metadata IP' => ['http://169.254.169.254/latest/meta-data/'],
        ];
    }

    /**
     * @test
     * @dataProvider getAllowedUrls
     */
    public function resolvePublicIp_should_accept_public_http_urls($url)
    {
        $this->assertNotSame(false, $this->resolvePublicIp($url));
    }

    public function getAllowedUrls()
    {
        return [
            'public http URL by IP' => ['http://93.184.216.34/file.html'],
            'public https URL by IP' => ['https://93.184.216.34/file.html'],
        ];
    }

    private function resolvePublicIp($url)
    {
        $parser = new IncludeFilePostprocessor($this->getMockForAbstractClass('helpers\Markdown\MarkdownParserInterface'));

        $method = new \ReflectionMethod($parser, 'resolvePublicIp');
        $method->setAccessible(true);

        return $method->invoke($parser, parse_url($url));
    }
}
