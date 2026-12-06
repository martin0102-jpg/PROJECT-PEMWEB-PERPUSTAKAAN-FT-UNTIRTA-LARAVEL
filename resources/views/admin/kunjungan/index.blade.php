@extends('layouts.app')
@section('title', 'Verifikasi Kunjungan')

@section('content')
<div class="page-head"><div><h1>Verifikasi kunjungan</h1><p>Periksa kunjungan mahasiswa lalu verifikasi atau tolak.</p></div></div>

<div class="card">
    @include('partials.tabs', ['tabs' => $tabs, 'aktif' => $status])

    @if ($daftar->isEmpty())
        <x-empty title="Tidak ada data kunjungan" text="Kunjungan yang diajukan mahasiswa akan muncul di sini." />
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Jam</th><th>Mahasiswa</th><th>Status</th><th>Diproses oleh</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($daftar as $k)
                    <tr>
                        <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                        <td>{{ substr($k->jam_submit, 0, 5) }}</td>
                        <td><span class="cell-user"><span class="avatar">{{ $k->user->inisial() }}</span><span><b>{{ $k->user->nama }}</b><br><span class="muted small">{{ $k->user->username }}</span></span></span></td>
                        <td><x-badge :status="$k->status" /></td>
                        <td>{{ $k->petugas?->nama ?? '-' }}</td>
                        <td class="aksi">
                            @if ($k->status === 'pending')
                                @foreach ([['verifikasi', 'Verifikasi', 'btn-ok', 'check'], ['tolak', 'Tolak', 'btn-danger', 'x']] as [$aksi, $label, $kelas, $ikon])
                                    <form class="inline" method="POST" action="{{ route('admin.kunjungan.proses', $k) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="aksi" value="{{ $aksi }}">
                                        <button class="btn btn-sm {{ $kelas }}" type="submit"><x-icon :name="$ikon" :size="15" />{{ $label }}</button>
                                    </form>
                                @endforeach
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $daftar->links() }}
    @endif
</div>
@endsection
