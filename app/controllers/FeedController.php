<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Post;
use App\Models\Setting;
use Core\Controller;

final class FeedController extends Controller
{
    public function rss(): void
    {
        $posts = (new Post())->latest(25);
        $settings = (new Setting())->all();

        header('Content-Type: application/rss+xml; charset=UTF-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo '<rss version="2.0"><channel>';
        echo '<title>' . e((string) ($settings['site_name'] ?? config('app.name'))) . '</title>';
        echo '<link>' . e(url()) . '</link>';
        echo '<description>' . e((string) ($settings['meta_description'] ?? 'Latest news feed')) . '</description>';
        foreach ($posts as $post) {
            echo '<item>';
            echo '<title>' . e((string) $post['title']) . '</title>';
            echo '<link>' . e(url('news/' . $post['slug'])) . '</link>';
            echo '<guid>' . e(url('news/' . $post['slug'])) . '</guid>';
            echo '<description>' . e((string) ($post['excerpt'] ?? '')) . '</description>';
            if (!empty($post['published_at'])) {
                echo '<pubDate>' . e(gmdate(DATE_RSS, strtotime((string) $post['published_at']))) . '</pubDate>';
            }
            echo '</item>';
        }
        echo '</channel></rss>';
    }
}
