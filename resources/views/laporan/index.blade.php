@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    @php
        $rupiah = fn ($angka) => 'Rp '.number_format((float) $angka, 0, ',', '.');
    @endphp

    <x-page-header judul="Laporan"
                   deskripsi="Pemasukan, pengeluaran, laba bersih, dan tagihan yang belum lunas." />

    <div class="mb-4 grid gap-4 md:grid-cols-2 lg:items-start">
    <div class="space-y-4">
    {{-- Filter bulan --}}
    <form method="GET" action="{{ route('laporan.index') }}"
          class="rounded-kr-md border border-kr-line bg-white p-3 shadow-kr-card">
        <label for="bulan" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-kr-muted">
            Bulan laporan
        </label>

        <div class="flex items-end gap-2">
            <input id="bulan"
                   type="month"
                   name="bulan"
                   value="{{ $bulan }}"
                   class="min-w-0 flex-1 rounded-kr-sm border border-kr-line-strong bg-white px-3 py-3 text-base text-kr-ink outline-none transition focus:border-kr-primary focus:ring-2 focus:ring-kr-primary/25">

            <button type="submit"
                    class="shrink-0 min-h-12 rounded-kr-sm bg-kr-primary px-4 py-3 text-base font-bold text-white transition hover:bg-kr-accent">
                Tampilkan
            </button>
        </div>
    </form>

    {{-- Ekspor laporan --}}
    <div class="flex flex-col gap-3 rounded-kr-md border border-kr-line bg-white p-3 shadow-kr-card">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wide text-kr-muted">Unduh laporan</p>
            <p class="mt-0.5 text-[11px] text-kr-faint">{{ $labelBulan }} &middot; siap dibuka di Excel atau dicetak</p>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('laporan.export.excel', ['bulan' => $bulan]) }}"
               class="inline-flex min-h-12 items-center justify-center gap-1.5 rounded-kr-sm border border-kr-line-strong bg-white px-3 py-2.5 text-sm font-bold text-kr-brown transition hover:bg-kr-soft active:scale-[0.99]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4.5 16.5v1.5A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18v-1.5" />
                </svg>
                Excel
            </a>

            <a href="{{ route('laporan.export.pdf', ['bulan' => $bulan]) }}"
               class="inline-flex min-h-12 items-center justify-center gap-1.5 rounded-kr-sm border border-kr-line-strong bg-white px-3 py-2.5 text-sm font-bold text-kr-brown transition hover:bg-kr-soft active:scale-[0.99]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4.5 16.5v1.5A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18v-1.5" />
                </svg>
                PDF
            </a>
        </div>
    </div>
    </div>

    {{-- Ringkasan AI --}}
    @php
        $ringkasanAi = session('ringkasan_ai');
        $ringkasanAiAktif = is_array($ringkasanAi) && ($ringkasanAi['bulan'] ?? null) === $bulan;
    @endphp

    <section class="flex flex-col rounded-kr-md border border-kr-line bg-white p-3 shadow-kr-card">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wide text-kr-muted">Ringkasan AI</p>
                <p class="mt-0.5 text-[11px] text-kr-faint">Ringkas angka {{ $labelBulan }} jadi beberapa kalimat.</p>
            </div>

            @if ($ringkasanAiAktif)
                <span class="shrink-0 rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-bold text-kr-muted">
                    Dibuat oleh AI
                </span>
            @endif
        </div>

        @if ($ringkasanAiAktif)
            <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-kr-brown">{{ $ringkasanAi['teks'] }}</p>
            <p class="mt-1.5 text-[11px] text-kr-faint">Dibuat {{ $ringkasanAi['waktu'] }} dari angka laporan.</p>
        @else
            <p class="mt-2 text-[11px] leading-snug text-kr-muted">
                Hanya angka total; tanpa nama atau kontak pelanggan.
            </p>
        @endif

        <div class="mt-2 flex flex-wrap gap-1.5">
            <span class="rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-semibold text-kr-muted">Pemasukan</span>
            <span class="rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-semibold text-kr-muted">Pengeluaran</span>
            <span class="rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-semibold text-kr-muted">Laba</span>
            <span class="rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-semibold text-kr-muted">Tagihan</span>
        </div>

        @if (session('ringkasan_ai_error'))
            <p class="mt-2 rounded-kr-sm bg-kr-warning-soft px-3 py-2 text-[11px] text-kr-warning">
                {{ session('ringkasan_ai_error') }}
            </p>
        @endif

        <form method="POST" action="{{ route('laporan.ringkasan-ai') }}" class="border-t border-kr-line/70 pt-3">
            @csrf
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <button type="submit"
                    class="inline-flex min-h-10 w-full items-center justify-center rounded-kr-sm border border-kr-line-strong bg-white px-3 py-2 text-xs font-bold text-kr-brown transition hover:bg-kr-soft active:scale-[0.99]">
                {{ $ringkasanAiAktif ? 'Buat ulang ringkasan' : 'Buat ringkasan' }}
            </button>
        </form>
    </section>
    </div>

    {{-- Ringkasan keuangan --}}
    <section class="mb-4 rounded-kr-md bg-kr-ink px-4 py-4 text-white shadow-kr-card lg:px-6 lg:py-5">
        <div class="lg:flex lg:items-center lg:justify-between lg:gap-6">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-white/70">Pemasukan &middot; {{ $labelBulan }}</p>
                <p class="mt-1 text-2xl font-bold tracking-tight tabular-nums">{{ $rupiah($pemasukan) }}</p>

                @if ($dpHangus > 0)
                    <p class="mt-1 text-[11px] text-white/60">
                        Termasuk DP hangus {{ $rupiah($dpHangus) }}.
                    </p>
                @endif
            </div>

            <div class="mt-3 grid grid-cols-2 gap-3 border-t border-white/10 pt-3 lg:mt-0 lg:w-1/2 lg:border-t-0 lg:pt-0">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-white/60">Total pengeluaran</p>
                    <p class="mt-0.5 text-sm font-bold text-kr-danger-soft tabular-nums">{{ $rupiah($totalPengeluaran) }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-white/60">
                        {{ $laba >= 0 ? 'Laba bersih' : 'Rugi' }}
                    </p>
                    <p class="mt-0.5 text-sm font-bold tabular-nums {{ $laba >= 0 ? 'text-kr-success-soft' : 'text-kr-danger-soft' }}">
                        {{ $rupiah(abs($laba)) }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Rincian pengeluaran per kategori --}}
    <section class="mb-4 rounded-kr-md border border-kr-line bg-white p-4 shadow-kr-card">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-kr-ink">Pengeluaran per kategori</h2>
                <p class="mt-0.5 text-[11px] text-kr-faint">{{ $jumlahTransaksi }} transaksi pada bulan ini</p>
            </div>
            <span class="shrink-0 rounded-full bg-kr-soft px-2 py-0.5 text-[11px] font-bold text-kr-muted">
                {{ $perKategori->count() }} kategori
            </span>
        </div>

        <div class="mt-3 grid gap-x-6 gap-y-4 border-t border-kr-line/70 pt-3 md:grid-cols-2">
            @forelse ($perKategori as $item)
                @php
                    $persen = $totalPengeluaran > 0
                        ? (int) round(((float) $item->total / $totalPengeluaran) * 100)
                        : 0;
                @endphp

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <p class="truncate text-sm font-semibold text-kr-brown">
                            {{ $item->kategori?->nama_kategori ?? 'Tanpa kategori' }}
                        </p>
                        <p class="shrink-0 text-sm font-bold text-kr-ink tabular-nums">{{ $rupiah($item->total) }}</p>
                    </div>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-kr-soft">
                        <div class="h-full rounded-full bg-kr-primary" style="width: {{ $persen }}%"></div>
                    </div>
                    <p class="mt-1 text-[11px] text-kr-faint">{{ $persen }}% dari total pengeluaran</p>
                </div>
            @empty
                <p class="text-xs text-kr-faint">
                    Belum ada pengeluaran pada bulan ini.
                </p>
            @endforelse
        </div>
    </section>

    {{-- Tagihan belum lunas --}}
    <section class="overflow-hidden rounded-kr-md border border-kr-line bg-white shadow-kr-card">
        <div class="flex items-start justify-between gap-3 border-b border-kr-line/70 px-4 py-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wide text-kr-faint">Laporan piutang</p>
                <h2 class="mt-0.5 text-base font-bold text-kr-ink">Tagihan belum lunas</h2>
            </div>
            <span class="shrink-0 rounded-full bg-kr-warning-soft px-2.5 py-1 text-[11px] font-bold text-kr-warning">
                {{ $tagihan->count() }} pesanan
            </span>
        </div>

        <div class="flex items-end justify-between gap-3 border-b border-kr-line/70 bg-kr-tint px-4 py-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-kr-accent/80">Total tagihan</p>
                <p class="mt-0.5 text-xl font-bold tracking-tight text-kr-accent tabular-nums">{{ $rupiah($totalTagihan) }}</p>
            </div>
            <p class="text-right text-[11px] text-kr-accent/70">Pesanan batal tidak dihitung.</p>
        </div>

        @if ($tagihan->isEmpty())
            <div class="p-4">
                <x-empty-state judul="Semua tagihan lunas"
                               deskripsi="Tidak ada pesanan aktif dengan tagihan yang belum dibayar.">
                    <a href="{{ route('pesanan.index') }}"
                       class="inline-flex min-h-12 items-center gap-1.5 rounded-kr-sm bg-kr-primary px-4 py-3 text-base font-bold text-white shadow-kr-raised transition hover:bg-kr-accent">
                        Lihat Pesanan
                    </a>
                </x-empty-state>
            </div>
        @else
            <div class="kr-table-wrap">
                <table class="kr-table kr-table--fixed">
                    <colgroup>
                        <col class="w-24">
                        <col>
                        <col class="w-24">
                        <col class="w-28">
                        <col class="w-28">
                        <col class="w-28">
                        <col class="w-20">
                    </colgroup>
                    <thead>
                        <tr>
                            <th scope="col">No. invoice</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tanggal acara</th>
                            <th scope="col" class="num">Total</th>
                            <th scope="col" class="num">Dibayar</th>
                            <th scope="col" class="num">Sisa tagihan</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tagihan as $item)
                            <tr>
                                <td data-label="No. invoice" class="cell-title">
                                    <a href="{{ route('pesanan.show', $item) }}"
                                       class="text-sm font-bold text-kr-ink transition hover:text-kr-primary">
                                        {{ $item->nomor }}
                                    </a>
                                </td>

                                <td data-label="Pelanggan">
                                    <span class="block text-sm font-semibold text-kr-ink">
                                        {{ $item->pelanggan?->nama ?? 'Pelanggan' }}
                                    </span>
                                    @if ($item->pelanggan?->no_telepon_wa)
                                        <span class="mt-0.5 block text-[11px] text-kr-faint">{{ $item->pelanggan->no_telepon_wa }}</span>
                                    @endif
                                </td>

                                <td data-label="Tanggal acara" class="whitespace-nowrap">
                                    {{ $item->tanggal_acara?->locale('id')->isoFormat('D MMM YYYY') }}
                                </td>

                                <td data-label="Total" class="num text-[15px] tabular-nums">{{ $rupiah($item->total) }}</td>

                                <td data-label="Dibayar" class="num text-[15px] tabular-nums">{{ $rupiah($item->total_dibayar) }}</td>

                                <td data-label="Sisa tagihan" class="num strong text-kr-danger text-[15px] tabular-nums">{{ $rupiah($item->sisa_tagihan) }}</td>

                                <td data-label="Status">
                                    <x-status-bayar :status="$item->status_bayar" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
