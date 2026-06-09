<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Lead;
use App\Models\Material;
use App\Models\Setting;
use Illuminate\Http\Request;

class KalkulatorController extends Controller
{
    public function index()
    {
        $setting   = Setting::first() ?? new Setting(['company_name' => 'Kitchen Set Indonesia']);
        $materials = Material::where('is_active', true)->orderBy('sort_order')->get();
        $designs   = Design::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.kalkulator', compact('setting', 'materials', 'designs'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'length_cm'   => 'required|numeric|min:10',
            'width_cm'    => 'required|numeric|min:10',
            'material_id' => 'required|exists:materials,id',
            'design_id'   => 'required|exists:designs,id',
        ]);

        $material = Material::findOrFail($request->material_id);
        $design   = Design::findOrFail($request->design_id);

        $length = (float) $request->length_cm;
        $width  = (float) $request->width_cm;

        // Kalkulasi: panjang (cm) x lebar (cm) -> m²
        $area         = ($length / 100) * ($width / 100);
        $basePrice    = $area * $material->price_per_m2;
        $designMarkup = $basePrice * ($design->markup_percentage / 100);
        $totalPrice   = $basePrice + $designMarkup;

        // Simpan lead
        $lead = Lead::create([
            'name'            => $request->name,
            'phone'           => $request->phone,
            'length_cm'       => $length,
            'width_cm'        => $width,
            'material_id'     => $material->id,
            'design_id'       => $design->id,
            'estimated_price' => $totalPrice,
            'material_name'   => $material->name,
            'design_name'     => $design->name,
        ]);

        $setting = Setting::first() ?? new Setting();

        // Generate WhatsApp message
        $waNumber  = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '628111000000');
        $message   = "Halo Admin,\n\nSaya ingin konsultasi Kitchen Set.\n\nData kebutuhan saya:\n";
        $message  .= "• Panjang : {$length} cm\n";
        $message  .= "• Lebar   : {$width} cm\n";
        $message  .= "• Bahan   : {$material->name}\n";
        $message  .= "• Desain  : {$design->name}";
        if ($request->name)  $message .= "\n• Nama    : {$request->name}";
        if ($request->phone) $message .= "\n• Telepon : {$request->phone}";
        $message  .= "\n\nEstimasi harga:\n" . "Rp " . number_format($totalPrice, 0, ',', '.');
        $message  .= "\n\nMohon informasi lebih lanjut.\nTerima kasih.";

        $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($message);

        return response()->json([
            'success'        => true,
            'area'           => round($area, 4),
            'base_price'     => $basePrice,
            'design_markup'  => $designMarkup,
            'total_price'    => $totalPrice,
            'material_name'  => $material->name,
            'material_price' => $material->price_per_m2,
            'design_name'    => $design->name,
            'design_markup_pct' => $design->markup_percentage,
            'wa_url'         => $waUrl,
            'lead_id'        => $lead->id,
        ]);
    }
}
