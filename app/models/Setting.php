<?php

declare(strict_types=1);

namespace App\Models;

final class Setting extends Model
{
    public function all(): array
    {
        if ($this->usingDatabase()) {
            $rows = $this->db->select('SELECT `key`, `value` FROM settings');
            $settings = [];
            foreach ($rows as $row) {
                $value = $row['value'];
                $decoded = json_decode((string) $value, true);
                $settings[$row['key']] = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
            }
            return $settings;
        }

        return $this->demo['settings'] ?? [];
    }

    public function save(array $data): void
    {
        $normalized = $this->normalize($data);

        if ($this->usingDatabase()) {
            foreach ($normalized as $key => $value) {
                $encoded = is_array($value) ? json_encode($value, JSON_THROW_ON_ERROR) : (string) $value;
                $this->db->execute(
                    'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
                    [$key, $encoded]
                );
            }
            return;
        }

        $settings = $this->all();
        foreach ($normalized as $key => $value) {
            $settings[$key] = $value;
        }

        $this->demo['settings'] = $settings;
        $sessionDemo = $this->demo;
        $sessionDemo['settings'] = $settings;
        \Core\Session::put('_demo_data', $sessionDemo);
    }

    public function ads(): array
    {
        if ($this->usingDatabase()) {
            return $this->db->select('SELECT position, code FROM ads ORDER BY id');
        }

        return $this->demo['ads'] ?? [];
    }

    public function saveAds(array $ads): void
    {
        $normalized = [];
        foreach (['header', 'sidebar', 'inline'] as $position) {
            $normalized[] = [
                'position' => $position,
                'code' => trim((string) ($ads[$position] ?? '')),
            ];
        }

        if ($this->usingDatabase()) {
            $this->db->execute('DELETE FROM ads');
            foreach ($normalized as $row) {
                $this->db->execute('INSERT INTO ads (position, code) VALUES (?, ?)', [$row['position'], $row['code']]);
            }
            return;
        }

        $this->demo['ads'] = $normalized;
        $sessionDemo = $this->demo;
        $sessionDemo['ads'] = $normalized;
        \Core\Session::put('_demo_data', $sessionDemo);
    }

    public function formData(): array
    {
        $settings = $this->all();
        $social = $settings['social_links'] ?? [];
        $ads = [];
        foreach ($this->ads() as $row) {
            $ads[$row['position']] = $row['code'];
        }

        return [
            'site_name' => $settings['site_name'] ?? config('app.name'),
            'tagline' => $settings['tagline'] ?? '',
            'meta_description' => $settings['meta_description'] ?? '',
            'breaking_news' => implode(PHP_EOL, $settings['breaking_news'] ?? []),
            'social_facebook' => $social['facebook'] ?? '',
            'social_twitter' => $social['twitter'] ?? '',
            'social_instagram' => $social['instagram'] ?? '',
            'ad_header' => $ads['header'] ?? '',
            'ad_sidebar' => $ads['sidebar'] ?? '',
            'ad_inline' => $ads['inline'] ?? '',
        ];
    }

    private function normalize(array $data): array
    {
        $breakingNews = preg_split('/\r\n|\r|\n/', (string) ($data['breaking_news'] ?? '')) ?: [];
        $breakingNews = array_values(array_filter(array_map(static fn (string $line): string => trim($line), $breakingNews), static fn (string $line): bool => $line !== ''));

        return [
            'site_name' => trim((string) ($data['site_name'] ?? '')),
            'tagline' => trim((string) ($data['tagline'] ?? '')),
            'meta_description' => trim((string) ($data['meta_description'] ?? '')),
            'breaking_news' => $breakingNews,
            'social_links' => [
                'facebook' => trim((string) ($data['social_facebook'] ?? '')),
                'twitter' => trim((string) ($data['social_twitter'] ?? '')),
                'instagram' => trim((string) ($data['social_instagram'] ?? '')),
            ],
        ];
    }
}
