<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;    

class DestinationController extends Controller
{
    // Fungsi untuk menampilkan tabel daftar wisata
    public function index()
    {
        // Mengambil semua data destinasi dari database
        $destinations = Destination::all();
        
        // Membuka file index.blade.php dan mengirimkan variabel $destinations
        return view('admin.destinations.index', compact('destinations'));
    }

    // Fungsi untuk menampilkan form tambah data
    public function create()
    {
        return view('admin.destinations.create');
    }

    // Fungsi penangkap data POST untuk simpan ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string|max:500',
            'description' => 'required|string',
            'maps_url' => 'required|url',
            'category' => 'required|in:wisata,kuliner',
            'price' => 'required|numeric',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '_' . $image->getClientOriginalName(); 
            $image->move(public_path('Asset'), $imageName);
        }

        Destination::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category' => $request->category,
            'description' => $request->description,
            'short_desc' => $request->short_desc,
            'maps_url' => $request->maps_url,
            'price' => $request->price,
            'cover_image' => $imageName,
            'is_active' => 1,
        ]);

        $destination->update($request->all());

        return redirect()->route('admin.destinations.index'); // Ubah redirect ke halaman index agar langsung melihat tabel
    }

    // 1. Menampilkan form edit
    public function edit($id)
    {
        $destination = Destination::findOrFail($id); // Cari data berdasarkan ID
        return view('admin.destinations.edit', compact('destination'));
    }

    // 2. Memproses perubahan data dari form edit
    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string|max:500',
            'description' => 'required|string',
            'maps_url' => 'required|url',
            'category' => 'required|in:wisata,kuliner',
            'price' => 'required|numeric',
            // Gambar boleh kosong (nullable) jika user tidak ingin mengganti foto
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric', 
        ]);

        $imageName = $destination->cover_image; // Jadikan foto lama sebagai default

        // Jika user mengunggah foto baru
        if ($request->hasFile('cover_image')) {
            // Hapus foto lama dari folder Asset
            $oldImagePath = public_path('Asset/' . $destination->cover_image);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // Simpan foto baru
            $image = $request->file('cover_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('Asset'), $imageName);
        }

        // Simpan perubahan ke database
        $destination->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category' => $request->category,
            'description' => $request->description,
            'short_desc' => $request->short_desc,
            'maps_url' => $request->maps_url,
            'price' => $request->price,
            'cover_image' => $imageName, // Pakai foto baru, atau tetap foto lama
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('admin.destinations.index');
    }

    // 3. Mengeksekusi penghapusan data
    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        // Hapus file fisik gambar dari folder agar hard disk tidak penuh
        $imagePath = public_path('Asset/' . $destination->cover_image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        // Hapus baris data dari tabel
        $destination->delete();

        return redirect()->route('admin.destinations.index');
    }


}