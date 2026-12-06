<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BukuRequest;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::cari($request->query('q'))->orderBy('judul')->paginate(8)->withQueryString();

        return view('admin.buku.index', ['buku' => $buku, 'q' => $request->query('q')]);
    }

    public function create()
    {
        return view('admin.buku.form', ['buku' => new Buku(['stok' => 1])]);
    }

    public function store(BukuRequest $request)
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);
        $data['penerbit'] = $data['penerbit'] ?? '';
        $data['isbn'] = $data['isbn'] ?? '';

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanCover($request->file('gambar'));
        }

        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku baru ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.form', ['buku' => $buku]);
    }

    public function update(BukuRequest $request, Buku $buku)
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);
        $data['penerbit'] = $data['penerbit'] ?? '';
        $data['isbn'] = $data['isbn'] ?? '';
        $lama = $buku->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanCover($request->file('gambar'));
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
        }

        $buku->update($data);

        // Buang file cover lama yang sudah tidak dipakai
        if ($lama && $lama !== $buku->gambar) {
            $this->hapusCover($lama);
        }

        return redirect()->route('admin.buku.index')->with('sukses', 'Data buku diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        // Aturan: buku yang pernah dipinjam tidak boleh dihapus (menjaga riwayat)
        if ($buku->peminjaman()->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sudah punya riwayat peminjaman.');
        }

        $buku->delete();
        $this->hapusCover($buku->gambar);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil dihapus.');
    }

    /** Menyimpan cover dengan nama acak. Ekstensi diambil dari isi file (bukan dari nama file asli). */
    private function simpanCover(UploadedFile $file): string
    {
        $nama = Str::random(16).'.'.$file->extension();
        $file->move(public_path('uploads/buku'), $nama);

        return $nama;
    }

    private function hapusCover(?string $nama): void
    {
        if ($nama && preg_match('/^[A-Za-z0-9]{16}\.(jpg|jpeg|png|webp)$/', $nama)) {
            File::delete(public_path('uploads/buku/'.$nama));
        }
    }
}
