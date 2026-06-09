<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    // 1. Menampilkan daftar berita di panel admin
    public function adminIndex()
    {
        $news = News::orderBy('published_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    // 2. Menampilkan formulir tambah berita
    public function create()
    {
        return view('admin.news.create');
    }

    // 3. Menyimpan berita baru ke database
    public function store(Request $request)
    {
        // 1. Tambahkan validasi untuk field 'author'
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:100', // Pastikan ini ada
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
        }

        // 2. Gunakan $request->author dari input form
        News::create([
            'title' => $request->title,
            'author' => $request->author, // Mengambil dari input form, bukan Auth::user()
            'content' => $request->content,
            'image' => $imagePath, 
            'published_at' => now(),
        ]);

        return redirect()->route('admin.news')->with('success', 'Berita berhasil diterbitkan!');
    }

    // 4. Menampilkan formulir edit berita
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    // 5. Memperbarui data berita (Sudah Diperbaiki Ke Kolom 'image')
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title'   => 'required|string|max:255',
            'author'  => 'required|string|max:100', 
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data teks
        $news->title = $request->title;
        $news->author = $request->author; 
        $news->content = $request->content;

        // Logika Update Gambar
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama jika ada
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            // 2. Simpan gambar baru
            $news->image = $request->file('image')->store('news', 'public');
        }

        $news->save();

        return redirect()->route('admin.news')->with('success', 'Artikel berhasil diperbarui!');
    }

    // 6. Menghapus berita (Sudah Diperbaiki Ke Kolom 'image')
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        
        // Hapus file fisik gambar dari penyimpanan lokal sebelum menghapus datanya
        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }
        
        $news->delete();

        return redirect()->route('admin.news')->with('success', 'Berita berhasil dihapus!');
    }
}