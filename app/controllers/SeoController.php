<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use Core\Controller;

final class SeoController extends Controller
{
    public function sitemap(): void
    {
        $urls = [
            ['loc' => url(), 'changefreq' => 'hourly', 'priority' => '1.0'],
            ['loc' => url('search'), 'changefreq' => 'daily', 'priority' => '0.5'],
        ];

        foreach ((new Category())->all() as $category) {
            $urls[] = ['loc' => url('category/' . $category['slug']), 'changefreq' => 'daily', 'priority' => '0.8'];
        }

        foreach ((new Post())->latest(500) as $post) {
            $urls[] = [
                'loc' => url('news/' . $post['slug']),
                'lastmod' => !empty($post['published_at']) ? date('c', strtotime((string) $post['published_at'])) : null,
                'changefreq' => 'daily',
                'priority' => '0.7',
            ];
        }

        header('Content-Type: application/xml; charset=UTF-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            echo '<url>';
            echo '<loc>' . e($url['loc']) . '</loc>';
            if (!empty($url['lastmod'])) {
                echo '<lastmod>' . e((string) $url['lastmod']) . '</lastmod>';
            }
            echo '<changefreq>' . e((string) $url['changefreq']) . '</changefreq>';
            echo '<priority>' . e((string) $url['priority']) . '</priority>';
            echo '</url>';
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo 'Sitemap: ' . url('sitemap.xml') . "\n";
    }
}
