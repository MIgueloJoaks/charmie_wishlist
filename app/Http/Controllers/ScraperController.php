<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\DomCrawler\Crawler;
use Throwable;

class ScraperController extends Controller
{
    /**
     * Scrape OpenGraph metadata from a product URL.
     */
    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url'],
        ]);

        $url = $validated['url'];
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $storeName = preg_replace('/^www\./', '', $host);

        try {
            $client = new Client([
                'timeout' => 5,
                'verify' => false,
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept-Language' => 'es-ES,es;q=0.9,en;q=0.8',
                ],
            ]);

            $response = $client->get($url);
            $html = (string) $response->getBody();

            $crawler = new Crawler($html);

            $title = $this->extractMeta($crawler, ['og:title', 'twitter:title']) ?? $crawler->filter('title')->text('');
            $imageUrl = $this->extractMeta($crawler, ['og:image', 'og:image:secure_url', 'twitter:image']);
            $extractedStore = $this->extractMeta($crawler, ['og:site_name']) ?? ucfirst(explode('.', $storeName)[0] ?? '');
            $price = $this->extractMeta($crawler, ['product:price:amount', 'og:price:amount']);

            // Limpieza básica del título
            $cleanTitle = trim(html_entity_decode((string) $title, ENT_QUOTES | ENT_HTML5));

            return response()->json([
                'success' => true,
                'title' => $cleanTitle ?: null,
                'image_url' => $imageUrl ?: null,
                'store_name' => $extractedStore ?: ucfirst(explode('.', $storeName)[0] ?? ''),
                'price' => $price ? (float) preg_replace('/[^0-9.]/', '', $price) : null,
            ]);
        } catch (Throwable) {
            // Fallback elegante: si la tienda bloquea scraping por bot, retornamos la tienda deducida por dominio
            return response()->json([
                'success' => false,
                'title' => null,
                'image_url' => null,
                'store_name' => ucfirst(explode('.', $storeName)[0] ?? ''),
                'price' => null,
            ]);
        }
    }

    /**
     * Helper to search through meta properties or names.
     *
     * @param  array<int, string>  $properties
     */
    private function extractMeta(Crawler $crawler, array $properties): ?string
    {
        foreach ($properties as $property) {
            $node = $crawler->filterXPath("//meta[@property='{$property}' or @name='{$property}']");
            if ($node->count() > 0) {
                $content = $node->attr('content');
                if ($content !== null && trim($content) !== '') {
                    return trim($content);
                }
            }
        }

        return null;
    }
}
