<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingZoneController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::orderBy('base_cost')->get();
        return view('admin.shipping.index', compact('zones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_name'   => 'required|string|max:100|unique:shipping_zones,city_name',
            'base_cost'   => 'required|numeric|min:0',
            'cost_per_kg' => 'required|numeric|min:0',
        ]);

        $validated['zone'] = $this->deriveZone((float) $validated['base_cost']);

        ShippingZone::create($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', "Kota {$validated['city_name']} berhasil ditambahkan ({$validated['zone']}).");
    }

    public function update(Request $request, ShippingZone $shippingZone)
    {
        $validated = $request->validate([
            'city_name'   => 'required|string|max:100|unique:shipping_zones,city_name,' . $shippingZone->id,
            'base_cost'   => 'required|numeric|min:0',
            'cost_per_kg' => 'required|numeric|min:0',
        ]);

        $validated['zone'] = $this->deriveZone((float) $validated['base_cost']);

        $shippingZone->update($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', "Kota {$validated['city_name']} berhasil diperbarui ({$validated['zone']}).");
    }

    public function destroy(ShippingZone $shippingZone)
    {
        $name = $shippingZone->city_name;
        $shippingZone->delete();

        return redirect()->route('admin.shipping.index')
            ->with('success', "Kota {$name} berhasil dihapus.");
    }

    /**
     * Auto-derive a tier label from the base cost. Used internally only.
     */
    private function deriveZone(float $baseCost): string
    {
        return match (true) {
            $baseCost < 100000 => 'Tier 1',
            $baseCost < 200000 => 'Tier 2',
            default            => 'Tier 3',
        };
    }
}
