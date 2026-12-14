<?php

namespace App\Http\Controllers;

use App\Models\PosSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PosSettingController extends Controller
{
    public function index()
    {
        $settings = PosSetting::firstOrCreate(
            ['id' => 1],
            [
                'tax_enabled' => false,
                'tax_type' => 'percentage',
                'tax_value' => 0,
                'service_fee_enabled' => false,
                'service_fee_type' => 'percentage',
                'service_fee_value' => 0,
                'store_name' => 'RUANG SEDUH',
            ]
        );

        return view('pos-settings.index', compact('settings'));
    }

    public function identity()
    {
        $settings = PosSetting::firstOrCreate(
            ['id' => 1],
            [
                'tax_enabled' => false,
                'tax_type' => 'percentage',
                'tax_value' => 0,
                'service_fee_enabled' => false,
                'service_fee_type' => 'percentage',
                'service_fee_value' => 0,
                'store_name' => 'RUANG SEDUH',
            ]
        );

        return view('pos-settings.identity', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'tax_enabled' => ['required', 'boolean'],
            'tax_type' => ['required', 'in:percentage,fixed'],
            'tax_value' => ['required', 'numeric', 'min:0'],
            'service_fee_enabled' => ['required', 'boolean'],
            'service_fee_type' => ['required', 'in:percentage,fixed'],
            'service_fee_value' => ['required', 'numeric', 'min:0'],
        ]);

        if (
            $validated['tax_type'] === 'percentage'
            && $validated['tax_value'] > 100
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'tax_value' => 'Persentase pajak maksimal 100%.'
                ]);
        }

        if (
            $validated['service_fee_type'] === 'percentage'
            && $validated['service_fee_value'] > 100
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'service_fee_value' => 'Persentase biaya layanan maksimal 100%.'
                ]);
        }

        PosSetting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return redirect()
            ->route('pos-settings.index')
            ->with('success', 'Pengaturan pajak dan biaya layanan berhasil disimpan.');
    }

    public function updateIdentity(Request $request)
    {
        $settings = PosSetting::firstOrCreate(
            ['id' => 1],
            [
                'tax_enabled' => false,
                'tax_type' => 'percentage',
                'tax_value' => 0,
                'service_fee_enabled' => false,
                'service_fee_type' => 'percentage',
                'service_fee_value' => 0,
                'store_name' => 'RUANG SEDUH',
            ]
        );

        $validated = $request->validate([
            'store_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\pL\s&.\'-]+$/u',
            ],

            'store_address' => [
                'required',
                'string',
                'max:2000',
            ],

            'store_phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+\s()-]+$/',
            ],

            'store_email' => [
                'required',
                'email',
                'max:255',
            ],

            'store_description' => [
                'required',
                'string',
                'max:2000',
                'regex:/^[^\d]+$/u',
            ],

            'store_logo' => array_merge(
                $settings->store_logo ? ['nullable'] : ['required'],
                [
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ]
            ),

            'remove_logo' => [
                'nullable',
                'boolean',
            ],

        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_name.regex' => 'Nama toko hanya boleh berisi huruf dan tanda baca. Angka tidak diperbolehkan.',

            'store_address.required' => 'Alamat toko wajib diisi.',

            'store_phone.required' => 'Nomor telepon wajib diisi.',
            'store_phone.regex' => 'Nomor telepon hanya boleh berisi angka dan tanda +, -, atau kurung.',

            'store_email.required' => 'Email toko wajib diisi.',
            'store_email.email' => 'Format email tidak valid.',

            'store_description.required' => 'Informasi tambahan wajib diisi.',
            'store_description.regex' => 'Informasi tambahan tidak boleh mengandung angka.',

            'store_logo.required' => 'Logo toko wajib diunggah.',
            'store_logo.image' => 'File logo harus berupa gambar.',
            'store_logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'store_logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $oldLogo = $settings->store_logo;

        if ($request->hasFile('store_logo')) {
            $validated['store_logo'] = $request->file('store_logo')
                ->store('store-logos', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $validated['store_logo'] = null;
        }

        unset($validated['remove_logo']);

        $settings->update($validated);

        if (
            $oldLogo
            && $oldLogo !== $settings->store_logo
        ) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('pos-settings.identity')
            ->with('success', 'Identitas toko berhasil diperbarui.');
    }
}