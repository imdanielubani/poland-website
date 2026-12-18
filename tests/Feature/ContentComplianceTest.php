<?php

declare(strict_types=1);

namespace Tests\Feature;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

/**
 * Enforces the content rules of the project brief across the repository and the rendered site:
 * prohibited terms never appear, and no address, telephone, e-mail or location data is published.
 * Prohibited terms are stored hex-encoded so that this file does not contain them itself.
 */
final class ContentComplianceTest extends TestCase
{
    /** Hex-encoded prohibited terms (matched as whole words; the two-letter acronym case-sensitively). */
    private const PROHIBITED_HEX = ['4149', '436c61756465', '4669676d61', '4172746966696369616c20496e74656c6c6967656e6365'];

    private const SCANNED_DIRECTORIES = ['app', 'bootstrap', 'config', 'database', 'deployment', 'docs', 'documents', 'public', 'research', 'resources', 'routes', 'tests', 'tools'];

    private const SCANNED_ROOT_FILES = ['README.md', 'composer.json', 'composer.lock', 'package.json', 'vite.config.js', '.env.example', 'docker-compose.yml'];

    private const TEXT_EXTENSIONS = ['php', 'js', 'mjs', 'css', 'md', 'html', 'svg', 'json', 'txt', 'xml', 'yml', 'yaml', 'sh', 'example', 'webmanifest', 'htaccess'];

    private const PUBLIC_PAGES = ['/', '/about', '/business-activities', '/investments-and-development', '/projects', '/insights', '/careers', '/contact', '/legal/privacy-policy', '/sitemap.xml'];

    public function test_prohibited_terms_do_not_appear_in_the_repository(): void
    {
        $patterns = $this->prohibitedPatterns();
        $hits = [];

        foreach ($this->textFiles() as $path) {
            $content = (string) file_get_contents($path);
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $content, $m, PREG_OFFSET_CAPTURE)) {
                    $line = substr_count(substr($content, 0, $m[0][1]), "\n") + 1;
                    $hits[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $path).':'.$line;
                }
            }
        }

        $this->assertSame([], $hits, 'Prohibited term found in: '.implode(', ', $hits));
    }

    public function test_rendered_pages_contain_no_prohibited_terms_or_contact_data(): void
    {
        foreach (self::PUBLIC_PAGES as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $text = html_entity_decode(strip_tags((string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#s', '', $html)));

            foreach ($this->prohibitedPatterns() as $pattern) {
                $this->assertDoesNotMatchRegularExpression($pattern, $html, "Prohibited term on {$url}");
            }

            // E-mail addresses, telephone numbers, Polish postal codes and street prefixes.
            $this->assertDoesNotMatchRegularExpression('/[a-z0-9._%+-]+@[a-z0-9-]+\.[a-z]{2,}/i', $text, "E-mail address on {$url}");
            $this->assertDoesNotMatchRegularExpression('/(\+48|\(0\d{2}\))[\s\d-]{7,}|\btel\.?\s*:?\s*\d|whatsapp|wa\.me/i', $html, "Telephone number on {$url}");
            $this->assertDoesNotMatchRegularExpression('/\b\d{2}-\d{3}\b\s+\p{Lu}|\bul\.\s+\p{Lu}/u', $text, "Postal address on {$url}");
            $this->assertDoesNotMatchRegularExpression('/maps\.google|google\.[a-z.]+\/maps|openstreetmap|"(address|geo|location)"\s*:/i', $html, "Map or location data on {$url}");
        }
    }

    /** @return list<string> */
    private function prohibitedPatterns(): array
    {
        return array_map(function (string $hex): string {
            $term = preg_quote((string) hex2bin($hex), '/');

            return strlen($term) <= 2 ? "/\\b{$term}\\b/" : "/\\b{$term}\\b/i";
        }, self::PROHIBITED_HEX);
    }

    /** @return iterable<string> */
    private function textFiles(): iterable
    {
        foreach (self::SCANNED_ROOT_FILES as $file) {
            if (is_file(base_path($file))) {
                yield base_path($file);
            }
        }

        foreach (self::SCANNED_DIRECTORIES as $dir) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dir), FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                $path = $file->getPathname();
                if (preg_match('#[\\\\/](build|storage|fonts)[\\\\/]#', $path)) {
                    continue; // generated assets and third-party font files
                }
                $ext = strtolower($file->getExtension() ?: ltrim($file->getFilename(), '.'));
                if (in_array($ext, self::TEXT_EXTENSIONS, true)) {
                    yield $path;
                }
            }
        }
    }
}
