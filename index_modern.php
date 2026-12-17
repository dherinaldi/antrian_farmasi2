<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Rawat Inap Muslimat Singosari | Pelayanan Farmasi</title>
    <link rel="stylesheet" href="assets/farmasi_modern.css">
    <script src="assets/farmasi_modern.js" defer></script>
</head>
<body>
    <div class="display">
        <header class="header">
            <div><h1>KRIMS | Pelayanan Farmasi</h1><p>Informasi pelayanan resep dan obat</p></div>
            <div class="datetime"><div id="clock">--:-- WIB</div><div id="date">Memuat tanggal...</div></div>
        </header>
        <main class="main">
            <section class="welcome" aria-labelledby="welcome-title">
                <h2 id="welcome-title">PELAYANAN FARMASI</h2>
                <p class="welcome-main">MOHON<br>MENUNGGU</p>
                <p class="welcome-note">Silakan menunggu panggilan petugas.</p>
            </section>
            <div class="queues">
                <section class="queue waiting" aria-labelledby="waiting-title">
                    <div class="queue-label"><h2 id="waiting-title">MENUNGGU</h2><p>Resep menunggu diterima petugas</p><small id="count-belum_diterima"></small></div>
                    <div id="belum_diterima" class="queue-items" aria-label="Daftar resep menunggu"><p class="empty">Memuat data...</p></div>
                </section>
                <section class="queue preparing" aria-labelledby="preparing-title">
                    <div class="queue-label"><h2 id="preparing-title">SEDANG DISIAPKAN</h2><p>Obat sedang dikerjakan</p><small id="count-dilayani"></small></div>
                    <div id="dilayani" class="queue-items" aria-label="Daftar resep dilayani"><p class="empty">Memuat data...</p></div>
                </section>
                <section class="queue ready" aria-labelledby="ready-title">
                    <div class="queue-label"><h2 id="ready-title">LAYANAN SELESAI</h2><p>Konfirmasi pengambilan kepada petugas</p><small id="count-selesai"></small></div>
                    <div id="selesai" class="queue-items" aria-label="Daftar layanan selesai"><p class="empty">Memuat data...</p></div>
                </section>
            </div>
        </main>
        <section class="service-times" aria-label="Informasi waktu pelayanan">
            <h2>Acuan waktu pelayanan resep</h2>
            <div><span>Nonracikan</span><strong>≤ 30 menit</strong></div>
            <div><span>Racikan</span><strong>≤ 60 menit</strong></div>
        </section>
        <footer>
            <p>Obat dapat selesai tidak berurutan. Mohon tunggu sampai Anda dipanggil.</p>
            <small id="connection-status" role="status">Menghubungkan ke data antrean...</small>
        </footer>
    </div>
</body>
</html>
