<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function __construct(private SettingsService $settings) {}

    public function index()
    {
        $grouped = $this->settings->grouped();

        $groupMeta = [
            'material'     => ['title' => 'Harga Material',  'desc' => 'Harga kayu per meter persegi. Berlaku untuk semua finishing.',         'icon' => 'park'],
            'finishing'    => ['title' => 'Harga Finishing', 'desc' => 'Biaya finishing per unit produk. Ditambahkan ke harga material.',     'icon' => 'brush'],
            'labor'        => ['title' => 'Biaya Jasa',      'desc' => 'Upah pengerjaan per unit. Bervariasi per tipe produk.',                 'icon' => 'handyman'],
            'configurator' => ['title' => 'Batas Dimensi',   'desc' => 'Batas minimum & maksimum input panjang, lebar, tebal dari pelanggan.', 'icon' => 'straighten'],
        ];

        return view('admin.pricing.index', compact('grouped', 'groupMeta'));
    }

    public function update(Request $request)
    {
        $payload = $request->input('settings', []);

        if (!is_array($payload) || empty($payload)) {
            return back()->with('error', 'Tidak ada nilai yang dikirim.');
        }

        $saved = 0;
        foreach ($payload as $id => $value) {
            $row = Setting::find($id);
            if (!$row) continue;

            // Coerce value based on declared type
            $coerced = match ($row->type) {
                'number', 'integer' => is_numeric($value) ? $value : 0,
                'boolean' => $value ? '1' : '0',
                'json'    => is_string($value) ? $value : json_encode($value),
                default   => is_array($value) ? json_encode($value) : (string) $value,
            };

            // Number validation: must be non-negative
            if (in_array($row->type, ['number', 'integer'], true) && $coerced < 0) {
                $coerced = 0;
            }

            $row->update(['value' => (string) $coerced]);
            $saved++;
        }

        $this->settings->flush();

        return back()->with('success', "{$saved} harga berhasil diperbarui.");
    }
}
