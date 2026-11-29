<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\GameModel;
use CodeIgniter\HTTP\ResponseInterface;

class Sitemap extends BaseController
{
    /**
     * Generate dynamic XML sitemap.
     * GET /sitemap.xml
     */
    public function index(): ResponseInterface
    {
        $gameModel = new GameModel();
        $games = $gameModel->where('status', 'active')->orderBy('name', 'ASC')->findAll();

        $staticPages = [
            ['url' => base_url(), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => base_url('game'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['url' => base_url('cara-order'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => base_url('faq'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => base_url('syarat'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['url' => base_url('privasi'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['url' => base_url('kontak'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static routes
        foreach ($staticPages as $page) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($page['url'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <changefreq>' . $page['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $page['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        // Active games
        foreach ($games as $game) {
            $gameUrl = base_url('game/' . $game['slug']);
            $lastMod = !empty($game['updated_at']) ? date('Y-m-d', strtotime((string) $game['updated_at'])) : date('Y-m-d');
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($gameUrl, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $lastMod . "</lastmod>\n";
            $xml .= "    <changefreq>daily</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $this->response
            ->setContentType('application/xml')
            ->setBody($xml);
    }

    /**
     * Generate dynamic robots.txt matching the active host URL.
     * GET /robots.txt
     */
    public function robots(): ResponseInterface
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin-cp/',
            'Disallow: /fake-payment/',
            'Disallow: /webhook/',
            'Disallow: /order/',
            'Disallow: /dashboard/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /magic-link',
            'Allow: /',
            'Allow: /game/',
            'Allow: /cara-order',
            'Allow: /faq',
            'Allow: /syarat',
            'Allow: /privasi',
            'Allow: /kontak',
            '',
            'Sitemap: ' . base_url('sitemap.xml'),
        ];

        return $this->response
            ->setContentType('text/plain; charset=UTF-8')
            ->setBody(implode("\n", $lines) . "\n");
    }
}

