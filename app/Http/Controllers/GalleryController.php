<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // Menampilkan semua foto yang diambil langsung dari database
    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        return view('admin.gallery.index', compact('galleries'));
    }

    // Memproses upload foto baru dan menyimpannya ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Maksimal 2MB
        ]);

        if ($request->hasFile('image')) {
            // Menyimpan fisik foto ke dalam folder public/storage/gallery
            $path = $request->file('image')->store('gallery', 'public');

            // Simpan record informasi ke database
            Gallery::create([
                'title' => $request->title,
                'image_path' => $path,
            ]);

            return redirect()->route('admin.gallery')->with('success', 'Foto berhasil diunggah ke galeri database!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah foto.');
    }

    // Menghapus foto dari database dan file fisiknya
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        // Hapus fisik file foto dari penyimpanan local server
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        // Hapus data dari database
        $gallery->delete();

        return redirect()->route('admin.gallery')->with('success', 'Foto berhasil dihapus dari database!');
    }
}