<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Rekam Medis</title>
        <style>
            body {
                font-family: 'Helvetica', 'Arial', sans-serif;
                font-size: 12px;
                line-height: 1.4;
                color: #333;
            }
            @page {
                margin: 25px;
            }
            .header {
                position: fixed;
                top: 0px;
                left: 0px;
                right: 0px;
                height: 80px;
                text-align: center;
                border-bottom: 2px solid #0d6efd;
                padding-bottom: 10px;
            }
            .header .clinic-name {
                font-size: 24px;
                font-weight: bold;
                color: #0d6efd;
            }
            .header .clinic-info {
                font-size: 11px;
                color: #555;
            }
            .footer {
                position: fixed;
                bottom: 0px;
                left: 0px;
                right: 0px;
                height: 40px;
                font-size: 10px;
                text-align: center;
                border-top: 1px solid #ccc;
                padding-top: 5px;
                color: #777;
            }
            .content {
                margin-top: 100px; /* Space for header */
                margin-bottom: 50px; /* Space for footer */
            }
            h1 {
                text-align: center;
                font-size: 18px;
                margin-bottom: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
                border-bottom: 1px solid #eee;
                padding-bottom: 10px;
            }
            .section {
                margin-bottom: 25px;
            }
            .section-title {
                font-size: 14px;
                font-weight: bold;
                color: #0d6efd;
                border-bottom: 1px solid #0d6efd;
                padding-bottom: 5px;
                margin-bottom: 10px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 15px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
                vertical-align: top;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
            }
            .patient-info-table td {
                border: none;
                padding: 4px 0;
            }
            .patient-info-table .label {
                font-weight: bold;
                width: 150px;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="clinic-name">{{ $headers['name'] }}</div>
            <div class="clinic-info">
                {{ $headers['address'] }} | Nomor Telepon: {{ $headers['contact'] }} | Email: {{ $headers['email'] }}
            </div>
        </div>

        <div class="footer">
            Dibuat tanggal: {{ \Carbon\Carbon::parse($created_at)->format('Y-m-d') }} | Rekam Medis untuk {{ $information['fullname'] }}
        </div>

        <div class="content">
            <h1>Dokumer Riwayat Medis Pasien</h1>
            <div class="section">
                <div class="section-title">Informasi Pasien</div>
                <table class="patient-info-table">
                    <tr>
                        <td class="label">Nama Lengkap:</td>
                        <td>{{ $information['fullname'] }}</td>
                        <td class="label">Tanggal Lahir:</td>
                        <td>{{ \Carbon\Carbon::parse($information['birthdate'])->format('F j, Y') }} (Umur: {{ \Carbon\Carbon::parse($information['birthdate'])->age }})</td>
                    </tr>
                    <tr>
                        <td class="label">ID Pasien:</td>
                        <td>#{{ $information['uuid'] }}</td>
                        <td class="label">Jenis Kelamin:</td>
                        <td>
                            @if ($information['gender'] == 'L')
                                Laki - Laki 
                            @else
                                Perempuan
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Alamat:</td>
                        <td colspan="3">{{ $information['address'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Telepon:</td>
                        <td>{{ $information['phone'] }}</td>
                        <td class="label">Kontak Darurat:</td>
                        <td>{{ $information['emrname'] }} ({{ $information['emrphone'] }})</td>
                    </tr>
                </table>
            </div>
            <div class="section">
                <div class="section-title">Keluhan dan Alergi Pasien</div>
                <table>
                    <thead>
                        <tr>
                            <th>Keluhan</th>
                            <th>Alergi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($compliants as $item)
                            <tr>
                                <td>{{ $item->compliant }}</td>
                                <td>{{ $item->allergies }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Tidak ada laporan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="section">
                <div class="section-title">Pengobatan</div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Ferkuensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prescriptions as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->dosage }}</td>
                                <td>{{ $item->frequency }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">Tidak ada laporan pengobatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="section">
                <div class="section-title">Riwayat Medis Sebelumnya</div>
                <table>
                    <thead>
                        <tr>
                            <th>Penyakit</th>
                            <th>Tanggal direkam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lastmedical as $item)
                            <tr>
                                <td>{{ $item->condition }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->diagnosed_at)->format('F Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Tidak ada laporan riwayat medis sebelumnya.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>