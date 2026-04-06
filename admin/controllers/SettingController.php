<?php

declare(strict_types=1);

namespace Admin\Controllers;

use App\Models\Setting;
use Core\Controller;
use Core\Session;

final class SettingController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $this->render('settings/index', [
            'pageTitle' => 'Settings',
            'adminUser' => Session::get('admin_user'),
            'settingsForm' => array_merge((new Setting())->formData(), Session::pull('settings_old', [])),
            'success' => Session::pull('success'),
            'error' => Session::pull('error'),
        ], 'main', 'admin');
    }

    public function update(): void
    {
        $this->guard();
        if (!Session::verifyCsrf((string) $this->input('_token'))) {
            Session::flash('error', 'Invalid security token.');
            $this->redirect('admin/settings');
        }

        $payload = [
            'site_name' => trim((string) $this->input('site_name')),
            'tagline' => trim((string) $this->input('tagline')),
            'meta_description' => trim((string) $this->input('meta_description')),
            'breaking_news' => trim((string) $this->input('breaking_news')),
            'social_facebook' => trim((string) $this->input('social_facebook')),
            'social_twitter' => trim((string) $this->input('social_twitter')),
            'social_instagram' => trim((string) $this->input('social_instagram')),
            'ad_header' => trim((string) $this->input('ad_header')),
            'ad_sidebar' => trim((string) $this->input('ad_sidebar')),
            'ad_inline' => trim((string) $this->input('ad_inline')),
        ];

        if ($payload['site_name'] === '') {
            Session::flash('error', 'Site name is required.');
            Session::flash('settings_old', $payload);
            $this->redirect('admin/settings');
        }

        $settingModel = new Setting();
        $settingModel->save($payload);
        $settingModel->saveAds([
            'header' => $payload['ad_header'],
            'sidebar' => $payload['ad_sidebar'],
            'inline' => $payload['ad_inline'],
        ]);

        Session::flash('success', 'Settings updated successfully.');
        $this->redirect('admin/settings');
    }

    private function guard(): void
    {
        if (!Session::get('admin_user')) {
            $this->redirect('admin');
        }
    }
}
