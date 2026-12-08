@extends('frame07.layout')

@section('title', 'FRAME.07 // Admin Dashboard')

@section('content')
<section class="poster-card crimson-accent">
    <h2>ADMIN PANEL // FRAME.07</h2>
    <p class="brand-sub">Verifikasi Pembayaran • Check-In Studio • Kirim Link Galeri</p>
</section>

<section class="poster-card">
    <h3>Check-In Kode Booking</h3>
    <form action="{{ route('admin.checkin') }}" method="POST" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
        @csrf
        <input type="text" name="booking_code" placeholder="Masukkan Kode Booking (contoh: F07-XXXXXX)" required style="flex:1; min-width:220px;">
        <button type="submit" class="btn">CHECK-IN SEKARANG</button>
    </form>
</section>

<section class="poster-card">
    <h3>Daftar Semua Reservasi ({{ $bookings->count() }})</h3>
    <div style="overflow-x:auto; margin-top:12px;">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Booth &amp; Jadwal</th>
                    <th>Total</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="mono"><strong>{{ $booking->booking_code }}</strong></td>
                        <td>
                            {{ $booking->customer_name }}<br>
                            <small>{{ $booking->customer_phone }}</small>
                            @if ($booking->is_ldr_gift)
                                <br><span class="badge badge-warn">LDR Gift: {{ $booking->recipient_name }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $booking->studio->code ?? '-' }} ({{ $booking->studio->branch->city ?? '-' }})<br>
                            <small>{{ optional($booking->session_date)->format('d M Y') }} • {{ $booking->session_slot }}</small>
                        </td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            @if ($booking->payment_proof)
                                <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="btn btn-sm btn-chrome">Lihat Bukti</a>
                            @else
                                <span style="opacity:0.6;">Belum upload</span>
                            @endif
                        </td>
                        <td>
                            @if ($booking->status === 'confirmed' || $booking->status === 'completed')
                                <span class="badge badge-ok">{{ strtoupper($booking->status) }}</span>
                            @elseif ($booking->status === 'checked_in')
                                <span class="badge badge-ok">CHECKED IN</span>
                            @else
                                <span class="badge badge-warn">{{ strtoupper(str_replace('_', ' ', $booking->status)) }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($booking->status === 'waiting_verification' || $booking->status === 'pending_payment')
                                <form action="{{ route('admin.confirm', $booking) }}" method="POST" style="margin-bottom:6px;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm">Confirm Bayar</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.gallery', $booking) }}" method="POST" style="display:flex; gap:4px; align-items:center;">
                                @csrf
                                <input type="url" name="photo_gallery_url" value="{{ $booking->photo_gallery_url }}" placeholder="https://link-galeri..." required style="min-width:140px; padding:4px 8px;">
                                <button type="submit" class="btn btn-sm btn-chrome">Simpan Galeri</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; opacity:0.7;">Belum ada data booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection