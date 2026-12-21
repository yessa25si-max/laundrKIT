<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cucian Siap Diambil - LaundrKIT</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FFF8FB; font-family: 'Segoe UI', Arial, sans-serif; color: #334155;">
    @php
        $pelanggan = $transaksi->pelanggan;
        $layanan = $transaksi->layanan;
        $namaPelanggan = trim(($pelanggan->first_name ?? '') . ' ' . ($pelanggan->last_name ?? ''));
        $namaPelanggan = $namaPelanggan !== '' ? $namaPelanggan : 'Pelanggan Setia';
    @endphp
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #FFF8FB; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #FFE4EE; overflow: hidden; box-shadow: 0 8px 24px rgba(217, 95, 145, 0.12);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #D95F91 0%, #B83267 100%); padding: 28px 32px; text-align: center; color: #FFFFFF;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 700;">LaundrKIT</h1>
                            <p style="margin: 6px 0 0; font-size: 14px; opacity: 0.92;">Kabar Gembira: Cucian Anda Telah Selesai &amp; Siap Diambil!</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 16px; font-size: 16px;">Halo, <strong>{{ $namaPelanggan }}</strong>!</p>
                            <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6;">
                                Pesanan laundry Anda dengan nomor resi <strong>{{ $transaksi->kode_transaksi }}</strong> telah <strong>Selesai</strong> diproses dan sudah siap diambil di outlet LaundrKIT.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="10" style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; margin-bottom: 24px; font-size: 14px;">
                                <tr>
                                    <td style="color: #64748B; width: 42%;">Kode Resi</td>
                                    <td style="font-weight: 700; color: #0F172A;">{{ $transaksi->kode_transaksi }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #64748B;">Paket Layanan</td>
                                    <td style="font-weight: 600; color: #0F172A;">{{ $layanan->nama_layanan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #64748B;">Berat / Jumlah</td>
                                    <td style="font-weight: 600; color: #0F172A;">{{ $transaksi->berat_jumlah }} {{ $layanan->satuan ?? 'Kg' }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #64748B;">Tanggal Masuk</td>
                                    <td style="color: #0F172A;">{{ \Carbon\Carbon::parse($transaksi->tgl_masuk)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #64748B;">Total Biaya</td>
                                    <td style="font-weight: 700; color: #16A34A;">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #64748B;">Status Pembayaran</td>
                                    <td style="font-weight: 700; color: {{ $transaksi->status_pembayaran === 'Lunas' ? '#16A34A' : '#DC2626' }};">
                                        {{ $transaksi->status_pembayaran }}
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin: 24px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $trackingUrl }}"
                                           style="display: inline-block; background: linear-gradient(135deg, #D95F91 0%, #B83267 100%); color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 15px; padding: 14px 28px; border-radius: 10px;">
                                            Pantau Detail Pesanan
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; color: #64748B; line-height: 1.5;">
                                Silakan tunjukkan kode resi <strong>{{ $transaksi->kode_transaksi }}</strong> saat pengambilan pakaian di outlet kami (Buka setiap hari 07.00 - 21.00 WIB).
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 18px 32px; text-align: center; font-size: 12px; color: #64748B; border-top: 1px solid #E2E8F0;">
                            Terima kasih telah mempercayakan perawatan pakaian Anda kepada <strong>LaundrKIT</strong>.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
