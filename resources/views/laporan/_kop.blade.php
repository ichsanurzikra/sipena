@php
    // Logo disematkan langsung ke PDF (base64) supaya pasti tampil
    $logoPath = public_path('images/logo.png');
    $logo = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
@endphp
<table width="100%" style="border-bottom:2px solid #0b1f4d;padding-bottom:8px;margin-bottom:14px">
    <tr>
        <td width="68" valign="middle">
            @if ($logo)
                <img src="data:image/png;base64,{{ $logo }}" width="58" height="58">
            @endif
        </td>
        <td valign="middle">
            <div style="font-size:22px;font-weight:bold;color:#1d4ed8;letter-spacing:1px">SIPENA</div>
            <div style="font-size:10px;font-weight:bold;color:#0b1f4d">SMA Syech Ahmad Chatib Al-Minangkabawi</div>
            <div style="font-size:8.5px;color:#475569">Sistem Informasi Penilaian</div>
        </td>
        <td align="right" valign="middle">
            <div style="font-size:15px;font-weight:bold;color:#0b1f4d">{{ $judul }}</div>
            <div style="font-size:11px;color:#334155">{{ $sub }}</div>
        </td>
    </tr>
</table>