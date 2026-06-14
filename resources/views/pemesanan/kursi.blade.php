@extends('layouts.app')
@section('title', 'Pilih Kursi')

@section('content')
<div class="booking-page">

    {{-- HEADER BIRU --}}
    <div class="booking-header">
        <a href="{{ route('beranda') }}" class="back-btn">
            <svg viewBox="0 0 24 24" width="24" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <h1 class="booking-title">Pilih Kursi</h1>
    </div>

    {{-- INFO RUTE --}}
    <div class="booking-route-info">
        <span class="route-badge">{{ $jadwal->kota_asal }}</span>
        <svg viewBox="0 0 24 24" width="18" fill="white"><path d="M4 11v2h12l-5.5 5.5 1.42 1.42L19.84 12l-7.92-7.92L10.5 5.5 16 11H4z"/></svg>
        <span class="route-badge">{{ $jadwal->kota_tujuan }}</span>
        <span class="route-date">{{ $jadwal->tanggal_label }}</span>
    </div>

    {{-- BODY PUTIH --}}
    <div class="booking-body">
        <div class="drag-bar"></div>

        {{-- TAB DECK --}}
        <div class="deck-tabs">
            <button class="deck-tab active" id="tab-lower" onclick="switchDeck('lower')">
                Lower Deck
            </button>
            <button class="deck-tab" id="tab-upper" onclick="switchDeck('upper')">
                Upper Deck
            </button>
        </div>

        {{-- LEGENDA --}}
        <div class="seat-legend">
            <div class="legend-item"><div class="seat-demo seat-available"></div><span>Tersedia</span></div>
            <div class="legend-item"><div class="seat-demo seat-booked"></div><span>Terisi</span></div>
            <div class="legend-item"><div class="seat-demo seat-selected"></div><span>Dipilih</span></div>
        </div>

        {{-- GRID KURSI LOWER DECK --}}
        <div id="deck-lower" class="seat-grid">
            <div class="seat-header-row">
                <span></span><span>A</span><span>B</span><span></span><span>C</span><span>D</span>
            </div>
            @foreach($lowerSeats as $rowIdx => $row)
            <div class="seat-row">
                <span class="row-label">{{ $rowIdx + 1 }}</span>
                @foreach($row as $colIdx => $status)
                    @php $kode = 'L-'.($rowIdx+1).chr(65+$colIdx); @endphp
                    @if($colIdx == 2)
                        <div class="seat-aisle"></div>
                    @endif
                    <div class="seat {{ $status == 1 ? 'seat-booked' : 'seat-available' }}"
                         data-kode="{{ $kode }}"
                         data-status="{{ $status }}"
                         @if($status == 0) onclick="toggleSeat(this)" @endif>
                        {{ $kode }}
                    </div>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- GRID KURSI UPPER DECK (hidden by default) --}}
        <div id="deck-upper" class="seat-grid" style="display:none">
            <div class="seat-header-row">
                <span></span><span>A</span><span>B</span><span></span><span>C</span><span>D</span>
            </div>
            @foreach($upperSeats as $rowIdx => $row)
            <div class="seat-row">
                <span class="row-label">{{ $rowIdx + 1 }}</span>
                @foreach($row as $colIdx => $status)
                    @php $kode = 'U-'.($rowIdx+1).chr(65+$colIdx); @endphp
                    @if($colIdx == 2)
                        <div class="seat-aisle"></div>
                    @endif
                    <div class="seat {{ $status == 1 ? 'seat-booked' : 'seat-available' }}"
                         data-kode="{{ $kode }}"
                         data-status="{{ $status }}"
                         @if($status == 0) onclick="toggleSeat(this)" @endif>
                        {{ $kode }}
                    </div>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- KURSI DIPILIH --}}
        <div class="selected-info">
            <span class="label-xs">Kursi dipilih:</span>
            <span id="selected-display" class="selected-display">–</span>
        </div>

        <div class="divider" style="margin: 16px 0"></div>

        {{-- FORM DATA PENUMPANG --}}
        <h3 class="form-section-title">Data Penumpang</h3>

        <form action="{{ route('pemesanan.pembayaran', $jadwal->id) }}" method="GET" id="form-kursi">
            <input type="hidden" name="kursi_dipilih" id="input-kursi">
            <input type="hidden" name="jenis_id" id="input-jenisid" value="NIK/KTP">

            <div class="form-group">
                <label>Nama Penumpang</label>
                <input type="text" name="nama" class="form-input" placeholder="Nama sesuai identitas" required>
            </div>

            <div class="form-group">
                <label>Jenis Identitas</label>
                <div class="id-type-row">
                    @foreach(['NIK/KTP', 'SIM', 'Paspor'] as $jenis)
                    <button type="button"
                            class="id-type-btn {{ $jenis == 'NIK/KTP' ? 'active' : '' }}"
                            onclick="selectIdType(this, '{{ $jenis }}')">
                        {{ $jenis }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Nomor Identitas</label>
                <input type="text" name="nomor_id" class="form-input" placeholder="Masukkan nomor identitas" required>
            </div>

            <button type="submit" class="btn-primary btn-block" id="btn-lanjut" disabled>
                Lanjut ke Pembayaran
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedSeats = [];

function switchDeck(deck) {
    document.getElementById('deck-lower').style.display = deck === 'lower' ? 'block' : 'none';
    document.getElementById('deck-upper').style.display = deck === 'upper' ? 'block' : 'none';
    document.getElementById('tab-lower').classList.toggle('active', deck === 'lower');
    document.getElementById('tab-upper').classList.toggle('active', deck === 'upper');
}

function toggleSeat(el) {
    const kode = el.dataset.kode;
    if (el.classList.contains('seat-selected')) {
        el.classList.remove('seat-selected');
        el.classList.add('seat-available');
        selectedSeats = selectedSeats.filter(s => s !== kode);
    } else {
        el.classList.remove('seat-available');
        el.classList.add('seat-selected');
        selectedSeats.push(kode);
    }
    updateUI();
}

function updateUI() {
    const display = document.getElementById('selected-display');
    const input   = document.getElementById('input-kursi');
    const btn     = document.getElementById('btn-lanjut');

    if (selectedSeats.length > 0) {
        display.textContent = selectedSeats.join(', ');
        input.value         = selectedSeats.join(', ');
        btn.disabled        = false;
    } else {
        display.textContent = '–';
        input.value         = '';
        btn.disabled        = true;
    }
}

function selectIdType(el, jenis) {
    document.querySelectorAll('.id-type-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('input-jenisid').value = jenis;
}

// Validasi kursi sebelum submit
document.getElementById('form-kursi').addEventListener('submit', function(e) {
    if (selectedSeats.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 kursi terlebih dahulu.');
    }
});
</script>
@endpush
