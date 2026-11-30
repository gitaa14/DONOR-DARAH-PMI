{{-- QR Code. Dipakai: @include('partials.qr', ['kode' => $donor->registration_code, 'size' => 180]) --}}
@php $ukuran = $size ?? 180; @endphp
@if(class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class))
    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size($ukuran)->margin(1)->generate($kode) !!}
@else
    {{-- Cadangan jika paket simple-qrcode belum terpasang (butuh internet) --}}
    <img src="https://api.qrserver.com/v1/create-qr-code/?size={{ $ukuran }}x{{ $ukuran }}&data={{ urlencode($kode) }}"
         alt="QR Code" width="{{ $ukuran }}" height="{{ $ukuran }}">
@endif
