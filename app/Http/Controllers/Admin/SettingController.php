<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventSetting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil pengaturan pertama, jika tidak ada buat baru (failsafe)
        $setting = EventSetting::firstOrCreate([], [
            'event_name' => 'Default Event',
            'event_date' => now(),
        ]);

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_description' => 'required|string',
            'event_location' => 'required|string',
            'event_date' => 'required|date',
            'kv_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $setting = EventSetting::first();

        $data = $request->only(['event_name', 'event_description', 'event_location', 'event_date']);

        // Handle Upload Gambar
        if ($request->hasFile('kv_image')) {
            // Hapus gambar lama jika ada
            if ($setting->kv_image && Storage::exists('public/' . $setting->kv_image)) {
                Storage::delete('public/' . $setting->kv_image);
            }
            
            // Simpan gambar baru
            $path = $request->file('kv_image')->store('settings', 'public');
            $data['kv_image'] = $path;
        }

        $setting->update($data);

        return back()->with('success', 'Pengaturan event berhasil diperbarui!');
    }
}