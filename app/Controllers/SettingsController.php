<?php

namespace App\Controllers;

use App\Models\Setting;
use Core\Controller;
use Throwable;

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $settings = new Setting();

        $this->view('admin/settings/index', [
            'templates' => Setting::TEMPLATES,
            'siteTitle' => $settings->get('site_title', (string)config('app.name', 'M Landing')),
            'siteUrl' => $settings->get('site_url', (string)config('app.url', '')),
            'activeTemplate' => $settings->get('site_template', 'modern'),
            'supportChannelEnabled' => $settings->get('support_channel_enabled', '0'),
            'supportChannelLabel' => $settings->get('support_channel_label', 'Telegram Channel'),
            'supportChannelUrl' => $settings->get('support_channel_url', ''),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        $this->requireAuth();
        $siteTitle = trim((string)($_POST['site_title'] ?? ''));
        $rawSiteUrl = rtrim(trim((string)($_POST['site_url'] ?? '')), '/');
        $template = (string)($_POST['site_template'] ?? 'modern');
        $supportEnabled = isset($_POST['support_channel_enabled']) ? '1' : '0';
        $supportLabel = trim((string)($_POST['support_channel_label'] ?? 'Telegram Channel'));
        $rawSupportUrl = trim((string)($_POST['support_channel_url'] ?? ''));

        if ($siteTitle === '' || mb_strlen($siteTitle) > 120) {
            flash('error', 'Site title is required and must be under 120 characters.');
            redirect('/admin/settings');
        }

        $safeSiteUrl = validate_http_url($rawSiteUrl);
        if ($safeSiteUrl === null || strlen($safeSiteUrl) > 255) {
            flash('error', 'Site URL must be a valid http or https URL.');
            redirect('/admin/settings');
        }

        if (!array_key_exists($template, Setting::TEMPLATES)) {
            flash('error', 'Invalid template selected.');
            redirect('/admin/settings');
        }

        $safeSupportUrl = '';
        if ($supportEnabled === '1') {
            $safeSupportUrl = validate_http_url($rawSupportUrl) ?? '';
            if ($safeSupportUrl === '') {
                flash('error', 'Support channel URL must be a valid http or https URL.');
                redirect('/admin/settings');
            }
        } elseif ($rawSupportUrl !== '') {
            $validated = validate_http_url($rawSupportUrl);
            if ($validated === null) {
                flash('error', 'Support channel URL must be a valid http or https URL.');
                redirect('/admin/settings');
            }
            $safeSupportUrl = $validated;
        }

        if ($supportLabel === '' || mb_strlen($supportLabel) > 80) {
            flash('error', 'Support channel label is required and must be under 80 characters.');
            redirect('/admin/settings');
        }

        $settings = new Setting();
        try {
            $settings->beginTransaction();
            $settings->set('site_title', $siteTitle);
            $settings->set('site_url', rtrim($safeSiteUrl, '/'));
            $settings->set('site_template', $template);
            $settings->set('support_channel_enabled', $supportEnabled);
            $settings->set('support_channel_label', $supportLabel);
            $settings->set('support_channel_url', $safeSupportUrl);
            $settings->commit();
        } catch (Throwable $e) {
            $settings->rollBack();
            error_log('Settings update error: ' . $e->getMessage());
            flash('error', 'Failed to update settings.');
            redirect('/admin/settings');
        }

        flash('success', 'Settings updated.');
        redirect('/admin/settings');
    }
}
