@extends('layouts.app')
@section('title', $buku->exists ? 'Ubah Buku' : 'Tambah Buku')

@section('content')
<div class="page-head">
    <div><h1>{{ $buku->exists ? 'Ubah buku' : 'Tambah buku' }}</h1><p>Lengkapi data buku dan unggah cover (opsional).</p></div>
    <a class="btn btn-ghost" href="{{ route('admin.buku.index') }}">Kembali</a>
</div>

<form class="card" method="POST" enctype="multipart/form-data" action="{{ $buku->exists ? route('admin.buku.update', $buku) : route('admin.buku.store') }}">
    @csrf
    @if ($buku->exists) @method('PUT') @endif

    @if ($errors->any())
        <div class="callout bad"><x-icon name="alert-triangle" :size="22" /><div><b>Periksa kembali isian Anda.</b> Ada {{ $errors->count() }} kesalahan pada form di bawah.</div></div>
    @endif

    <div class="grid-form">
        @foreach ([['judul', 'Judul', 'text'], ['penulis', 'Penulis', 'text'], ['penerbit', 'Penerbit', 'text'], ['tahun', 'Tahun terbit', 'number'], ['isbn', 'ISBN', 'text'], ['stok', 'Stok', 'number']] as [$nama, $label, $tipe])
            <div class="field">
                <label for="{{ $nama }}">{{ $label }}</label>
                <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}" @if ($tipe === 'number') min="0" @endif class="input @error($nama) is-invalid @enderror" value="{{ old($nama, $buku->{$nama}) }}" @if (in_array($nama, ['judul', 'penulis', 'tahun', 'stok'])) required @endif>
                @error($nama)<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>

    <div class="field">
        <label>Cover buku <span class="muted small">(JPG, PNG, atau WebP, maksimal 2 MB)</span></label>
        <div class="dropzone">
            @if ($buku->gambar_url)<img class="dz-preview" src="{{ $buku->gambar_url }}" alt="Cover saat ini">@endif
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" aria-label="Pilih cover buku">
            <div class="dz-teks muted"><x-icon name="upload" :size="26" /><br>Seret gambar ke sini atau klik untuk memilih</div>
        </div>
        @error('gambar')<div class="err"><x-icon name="alert" :size="15" />{{ $message }}</div>@enderror
        @if ($buku->gambar)
            <label class="check"><input type="checkbox" name="hapus_gambar" value="1"> Hapus cover saat ini</label>
        @endif
    </div>

    <div class="actions-row">
        <button class="btn" type="submit"><x-icon name="check" :size="18" />{{ $buku->exists ? 'Simpan perubahan' : 'Tambah buku' }}</button>
        <a class="btn btn-ghost" href="{{ route('admin.buku.index') }}">Batal</a>
    </div>
</form>
@endsection
