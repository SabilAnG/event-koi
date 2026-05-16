<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private array $schema = [
        'general' => [
            'site_name'         => ['type' => 'string',  'label' => 'Nama Situs',           'default' => 'Koi Show'],
            'site_tagline'      => ['type' => 'string',  'label' => 'Tagline',              'default' => 'Platform Event Koi Indonesia'],
            'contact_email'     => ['type' => 'string',  'label' => 'Email Kontak',         'default' => 'info@koishow.local'],
            'contact_phone'     => ['type' => 'string',  'label' => 'Telepon Kontak',       'default' => '+62 812 3456 7890'],
            'contact_whatsapp'  => ['type' => 'string',  'label' => 'WhatsApp Bantuan',     'default' => '+62 812 3456 7890'],
        ],
        'registration' => [
            'payment_deadline_hours' => ['type' => 'number',  'label' => 'Batas Bayar (jam)', 'default' => 24, 'description' => 'Berapa jam peserta harus bayar setelah registrasi'],
            'default_entry_fee'      => ['type' => 'number',  'label' => 'Biaya Default (Rp)', 'default' => 250000],
            'allow_self_register'    => ['type' => 'boolean', 'label' => 'Izinkan Daftar Mandiri', 'default' => true],
        ],
        'event' => [
            'event_reminder_days'   => ['type' => 'number', 'label' => 'Reminder H- (hari)', 'default' => 3],
            'show_leaderboard_live' => ['type' => 'boolean','label' => 'Leaderboard Realtime', 'default' => true],
        ],
        'message' => [
            'welcome_message'     => ['type' => 'text', 'label' => 'Pesan Welcome (Dashboard)', 'default' => 'Selamat datang! Daftarkan koi Anda dan ikuti event terbaik di Indonesia.'],
            'payment_instruction' => ['type' => 'text', 'label' => 'Instruksi Pembayaran',     'default' => 'Transfer ke salah satu rekening yang tersedia, lalu upload bukti transfer.'],
        ],
    ];

    public function index(): View
    {
        $values = [];
        foreach ($this->schema as $group => $fields) {
            foreach ($fields as $key => $meta) {
                $values[$key] = Setting::get($key, $meta['default']);
            }
        }
        return view('admin.settings.index', [
            'schema' => $this->schema,
            'values' => $values,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach ($this->schema as $group => $fields) {
            foreach ($fields as $key => $meta) {
                $value = $request->input($key);
                if ($meta['type'] === 'boolean') {
                    $value = $request->boolean($key);
                }
                Setting::set($key, $value, [
                    'type'        => $meta['type'],
                    'group'       => $group,
                    'label'       => $meta['label'],
                    'description' => $meta['description'] ?? null,
                ]);
            }
        }
        return back()->with('success', 'Setting berhasil disimpan.');
    }
}
