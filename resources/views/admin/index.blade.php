@extends('layouts.app')
@section('title', 'Admin')

@section('content')
<div class="admin-page">

    {{-- HEADER --}}
    <div class="admin-header">
        <div class="admin-brand">
            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
            Admin Panel
        </div>
        <span style="color:rgba(255,255,255,.7); font-size:13px">
            BusGo Operator Dashboard
        </span>
    </div>

    {{-- TAB SWITCH --}}
    <div class="admin-tabs">
        <button class="admin-tab active" id="tab-ekspedisi" onclick="switchTab('ekspedisi')">
            <svg viewBox="0 0 24 24" width="18"><path d="M4 16c0 .88.39 1.67 1 2.22V20c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h8v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4s-8 .5-8 4v10zm3.5 1c-.83 0-1.5-.67-1.5-1.5S6.67 14 7.5 14s1.5.67 1.5 1.5S8.33 17 7.5 17zm9 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm1.5-6H6V6h12v5z"/></svg>
            Ekspedisi ({{ $ekspedisi->count() }})
        </button>
        <button class="admin-tab" id="tab-penumpang" onclick="switchTab('penumpang')">
            <svg viewBox="0 0 24 24" width="18"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            Riwayat Penumpang ({{ $penumpang->count() }})
        </button>
    </div>

    {{-- BODY --}}
    <div class="admin-body">

        {{-- ═══════════ TAB EKSPEDISI ═══════════ --}}
        <div id="content-ekspedisi" class="admin-content">
            @if($ekspedisi->isEmpty())
                <div class="data-kosong">
                    <svg viewBox="0 0 24 24" width="64" fill="#ccc"><path d="M4 16c0 .88.39 1.67 1 2.22V20c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h8v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4s-8 .5-8 4v10z"/></svg>
                    <p>Belum ada data ekspedisi</p>
                </div>
            @else
                <div class="admin-grid">
                    @foreach($ekspedisi as $i => $e)
                    @php
                        $persen = $e->total_kursi > 0 ? ($e->kursi_terisi / $e->total_kursi) * 100 : 0;
                    @endphp
                    <div class="admin-card">
                        <div class="admin-card-header" style="background:#0A47A2">
                            <span class="admin-card-no">{{ $i + 1 }}</span>
                            <span class="admin-card-title">{{ $e->rute }}</span>
                            <svg viewBox="0 0 24 24" width="22" fill="rgba(255,255,255,.6)"><path d="M4 16c0 .88.39 1.67 1 2.22V20c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h8v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4s-8 .5-8 4v10z"/></svg>
                        </div>
                        <div class="admin-card-body">
                            <div class="admin-row"><span>Terminal</span><span>{{ $e->terminal }}</span></div>
                            <div class="admin-row"><span>Berangkat</span><span>{{ $e->jam_berangkat }}</span></div>
                            <div class="admin-row"><span>Tiba</span><span>{{ $e->jam_tiba }}</span></div>
                            <div class="admin-row"><span>Durasi</span><span>{{ $e->travel_time }}</span></div>
                            <div class="admin-row"><span>Tanggal</span><span>{{ $e->tanggal_label }}</span></div>
                            <div class="admin-divider"></div>
                            <div class="admin-row">
                                <span>Harga/Kursi</span>
                                <span class="admin-harga">{{ $e->harga_format }}</span>
                            </div>

                            <div style="margin-top:14px">
                                <div class="admin-row" style="margin-bottom:8px">
                                    <span style="font-weight:600; color:#333">
                                        Kursi Terisi: {{ $e->kursi_terisi }} / {{ $e->total_kursi }}
                                    </span>
                                    <span class="admin-badge {{ $e->kursi_tersedia > 0 ? 'badge-green' : 'badge-red' }}">
                                        {{ $e->kursi_tersedia > 0 ? $e->kursi_tersedia.' tersedia' : 'Penuh' }}
                                    </span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill {{ $persen > 80 ? 'progress-red' : '' }}"
                                         style="width: {{ $persen }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ═══════════ TAB PENUMPANG ═══════════ --}}
        <div id="content-penumpang" class="admin-content" style="display:none">
            @if($penumpang->isEmpty())
                <div class="data-kosong">
                    <svg viewBox="0 0 24 24" width="64" fill="#ccc"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3z"/></svg>
                    <p>Belum ada penumpang yang memesan</p>
                </div>
            @else
                <div class="admin-grid">
                    @foreach($penumpang as $i => $p)
                    @php
                        $statusClass = match($p->status) {
                            'confirmed' => 'badge-green',
                            'pending'   => 'badge-orange',
                            default     => 'badge-red',
                        };
                    @endphp
                    <div class="admin-card">
                        <div class="admin-card-header" style="background:#1B2E4B">
                            <span class="admin-card-no">{{ $i + 1 }}</span>
                            <span class="admin-card-title" style="letter-spacing:1px">{{ $p->kode_booking }}</span>
                            <span class="admin-badge {{ $statusClass }}">{{ strtoupper($p->status) }}</span>
                        </div>
                        <div class="admin-card-body">
                            <div class="admin-row"><span>Nama</span><span>{{ $p->nama_penumpang }}</span></div>
                            <div class="admin-row"><span>{{ $p->jenis_id }}</span><span>{{ $p->nomor_id }}</span></div>
                            <div class="admin-row"><span>Kursi</span><span>{{ $p->kursi_dipilih }}</span></div>
                            <div class="admin-row"><span>Rute</span><span>{{ $p->jadwal->rute ?? '-' }}</span></div>
                            <div class="admin-row"><span>Tanggal</span><span>{{ $p->jadwal->tanggal_label ?? '-' }}</span></div>
                            <div class="admin-row"><span>Jam</span><span>{{ $p->jadwal->jam_berangkat ?? '-' }}</span></div>
                            <div class="admin-row"><span>Terminal</span><span>{{ $p->jadwal->terminal ?? '-' }}</span></div>
                            <div class="admin-row"><span>Metode Bayar</span><span>{{ $p->metode_pembayaran }}</span></div>
                            <div class="admin-divider"></div>
                            <div class="admin-row">
                                <span>Total Harga</span>
                                <span class="admin-harga">{{ $p->harga_format }}</span>
                            </div>
                            <div class="admin-row">
                                <span style="font-size:12px">Tanggal Pesan</span>
                                <span style="font-size:12px; color:#888">{{ $p->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function switchTab(tab) {
    document.getElementById('content-ekspedisi').style.display = tab === 'ekspedisi' ? 'block' : 'none';
    document.getElementById('content-penumpang').style.display = tab === 'penumpang' ? 'block' : 'none';
    document.getElementById('tab-ekspedisi').classList.toggle('active', tab === 'ekspedisi');
    document.getElementById('tab-penumpang').classList.toggle('active', tab === 'penumpang');
}
</script>
@endpush
