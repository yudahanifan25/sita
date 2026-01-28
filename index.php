<?php
require_once __DIR__ . '/app/bootstrap.php';
requireLogin();

$user = currentUser();
$role = $user['role'];
$uid  = $user['id'];

// ==========================================
// 1. DATA FETCHING (LOGIC DASHBOARD)
// ==========================================
$stats = [];

// A. DATA UNTUK MAHASISWA
if ($role == 'mahasiswa') {
    // JOIN ke program_studi biar dapet nama_prodi
    $mhs = $conn->query("
        SELECT m.id, m.jenis_kegiatan, m.npm, p.nama_prodi 
        FROM mahasiswa m
        JOIN program_studi p ON p.id = m.prodi_id
        WHERE m.user_id = $uid
    ")->fetch_assoc();

    if ($mhs) {
        $stats['jenis'] = $mhs['jenis_kegiatan'];
        $stats['prodi'] = $mhs['nama_prodi'];
        $stats['npm']   = $mhs['npm'];

        if ($mhs['jenis_kegiatan'] == 'TA') {
            $q = $conn->query("SELECT status, judul_usulan FROM ta_pengajuan_judul WHERE mahasiswa_id={$mhs['id']} ORDER BY created_at DESC LIMIT 1");
            $dataTA = $q->fetch_assoc();
            $stats['status_ta'] = $dataTA ? strtoupper($dataTA['status']) : 'BELUM MENGAJUKAN';
            $stats['judul']     = $dataTA ? $dataTA['judul_usulan'] : '-';
        } elseif ($mhs['jenis_kegiatan'] == 'PKPA') {
            $q = $conn->query("SELECT status FROM pkpa_tahap WHERE mahasiswa_id={$mhs['id']} AND status='aktif'");
            $stats['status_pkpa'] = ($q->num_rows > 0) ? 'SEDANG PKPA' : 'BELUM/SELESAI';
        }
    }
}

// B. DATA UNTUK PANITIA
if ($role == 'panitia') {
    $cekUnit = $conn->query("SELECT unit_panitia FROM panitia WHERE user_id=$uid")->fetch_assoc();
    $stats['unit'] = $cekUnit ? strtoupper($cekUnit['unit_panitia']) : 'UMUM';
    
    // Hitung yang perlu direview
    if ($stats['unit'] == 'TA_S1') {
        $c = $conn->query("SELECT COUNT(*) as total FROM ta_pengajuan_judul WHERE status='diajukan'")->fetch_assoc();
        $stats['pending'] = $c['total'];
    }
}

// C. DATA UNTUK DOSEN
if ($role == 'dosen') {
    // Hitung validasi judul (Undangan kolaborasi)
    $c = $conn->query("
        SELECT COUNT(*) as total 
        FROM ta_pembimbing tp
        JOIN ta_pengajuan_judul p ON p.mahasiswa_id = tp.mahasiswa_id
        WHERE tp.dosen_id = $uid 
          AND tp.status_personal = 'menunggu'
          AND p.status != 'revisi' AND p.status != 'ditolak'
    ")->fetch_assoc();
    $stats['req_validasi'] = $c['total'];
}

// ==========================================
// 2. LOGIC WAKTU & SAPAAN
// ==========================================
$jam = date('H');
$salam = "Selamat Pagi";
if ($jam >= 11 && $jam < 15) $salam = "Selamat Siang";
elseif ($jam >= 15 && $jam < 18) $salam = "Selamat Sore";
elseif ($jam >= 18) $salam = "Selamat Malam";

?>

<?php include __DIR__ . '/views/layout/header.php'; ?>
<?php include __DIR__ . '/views/layout/sidebar.php'; ?>

<style>
    /* Background Gradient Gelap & Mewah */
    .content-wrapper {
        background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%) !important;
        color: #e0e6ed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 92vh;
    }

    /* Hero Card (Panel Utama) */
    .hero-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        position: relative;
        overflow: hidden;
    }
    .hero-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%;
        background: linear-gradient(to bottom, #00c6ff, #0072ff);
    }

    .hero-title {
        font-weight: 700; font-size: 2.2rem; margin-bottom: 10px; color: #fff;
        text-shadow: 0 0 20px rgba(0, 198, 255, 0.3);
    }

    .hero-subtitle {
        font-size: 1.1rem; color: #b0c4de; font-weight: 300; max-width: 700px;
    }

    /* Glass Cards (Stats) */
    .glass-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 25px;
        height: 100%;
        transition: transform 0.3s;
        position: relative;
    }
    .glass-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.08);
        border-color: #00c6ff;
        box-shadow: 0 0 20px rgba(0, 198, 255, 0.2);
    }

    .glass-label {
        text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; color: #81ecec; margin-bottom: 5px;
    }
    .glass-number {
        font-size: 2rem; font-weight: 700; color: #fff;
    }
    .glass-icon {
        position: absolute; right: 20px; bottom: 20px; font-size: 2.5rem; color: rgba(255, 255, 255, 0.1);
    }
    .glass-text-full {
        word-wrap: break-word; overflow-wrap: break-word;
    }

    /* Shortcut Buttons */
    .btn-shortcut {
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff; border-radius: 50px; padding: 10px 20px; transition: all 0.3s;
        background: rgba(0,0,0,0.3);
    }
    .btn-shortcut:hover {
        background: rgba(0, 198, 255, 0.2); border-color: #00c6ff; color: #fff;
    }
    .btn-shortcut i { margin-right: 8px; }

</style>

<div class="content-wrapper">
    
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h5 class="m-0 text-info text-uppercase font-weight-bold" style="letter-spacing: 1.5px;">
                        <i class="fas fa-network-wired mr-2"></i> Sistem Informasi Tugas Akhir & Bimbingan PKPA FMIPA
                    </h5>
                </div>
                <div class="col-sm-4 text-right">
                    <small class="text-light opacity-50">
                        <i class="far fa-calendar-alt mr-1"></i> <?= date('l, d F Y') ?>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid pt-2">

            <div class="hero-card">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <h1 class="hero-title">
                            <?= $salam ?>, <span style="color: #00c6ff;"><?= htmlspecialchars($user['nama']) ?></span>.
                        </h1>
                        <p class="hero-subtitle">
                            Anda login sebagai <strong><?= strtoupper($role) ?></strong>. <br>
                            Akses panel kontrol Sistem Tugas akhir dan Bimbingan PKPA di sini. 
                        </p>
                    </div>
                    <div class="col-md-3 text-right d-none d-md-block">
                        <i class="fas fa-user-astronaut fa-spin" style="font-size: 6rem; color: rgba(255,255,255,0.05); animation-duration: 20s;"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                
                <div class="col-lg-3 col-6 mb-4">
                    <div class="glass-card">
                        <div class="glass-label">Identitas Pengguna</div>
                        <div class="glass-text-full" style="font-size: 1.1rem; font-weight: bold; margin-top:5px; color:#fff;">
                            <?= htmlspecialchars($user['nama']) ?>
                        </div>
                        <div style="font-size: 0.9rem; color: #aaa; margin-top: 5px;"><?= strtoupper($role) ?></div>
                        <i class="fas fa-id-badge glass-icon"></i>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-4">
                    <div class="glass-card">
                        <div class="glass-label">Waktu Server</div>
                        <div class="glass-number" id="realtime-clock"><?= date('H:i') ?></div>
                        <small class="text-muted">WIB (Indonesia)</small>
                        <i class="fas fa-clock glass-icon"></i>
                    </div>
                </div>

                <?php if ($role == 'mahasiswa'): ?>
                    <div class="col-lg-3 col-6 mb-4">
                        <div class="glass-card" style="border-left: 4px solid #00c6ff;">
                            <div class="glass-label">Program Studi</div>
                            <div style="font-size: 1.3rem; font-weight: 700; color: #fff; margin-top:5px;">
                                <?= $stats['prodi'] ?? '-' ?>
                            </div>
                            <small class="text-info"><?= $stats['npm'] ?? '' ?></small>
                            <i class="fas fa-graduation-cap glass-icon"></i>
                        </div>
                    </div>

                    <?php if (($stats['jenis'] ?? '') == 'TA'): ?>
                        <div class="col-lg-3 col-6 mb-4">
                            <div class="glass-card" style="border-left: 4px solid #f39c12;">
                                <div class="glass-label">Status Tugas Akhir</div>
                                <div style="font-size: 1.1rem; font-weight: bold; color: #f39c12; margin-top:5px;">
                                    <?= $stats['status_ta'] ?>
                                </div>
                                <a href="app/modules/mahasiswa/ta_pengajuan.php" class="btn btn-xs btn-outline-light mt-2">Cek Detail</a>
                                <i class="fas fa-file-contract glass-icon"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>


                <?php if ($role == 'panitia'): ?>
                    <div class="col-lg-3 col-6 mb-4">
                        <div class="glass-card" style="border-left: 4px solid #e74c3c;">
                            <div class="glass-label">Unit Kerja</div>
                            <div style="font-size: 1.5rem; font-weight: bold; color: #fff;">
                                <?= $stats['unit'] ?>
                            </div>
                            <i class="fas fa-users-cog glass-icon"></i>
                        </div>
                    </div>

                    <?php if (($stats['unit'] ?? '') == 'TA_S1'): ?>
                        <div class="col-lg-3 col-6 mb-4">
                            <div class="glass-card" style="background: rgba(231, 76, 60, 0.1);">
                                <div class="glass-label text-danger">Perlu Review</div>
                                <div class="glass-number text-danger"><?= $stats['pending'] ?? 0 ?></div>
                                <a href="app/modules/panitia/ta_pengajuan.php" class="btn btn-xs btn-danger mt-1">Proses Sekarang</a>
                                <i class="fas fa-exclamation-circle glass-icon text-danger"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>


                <?php if ($role == 'dosen'): ?>
                    <div class="col-lg-3 col-6 mb-4">
                        <div class="glass-card" style="border-left: 4px solid #2ecc71;">
                            <div class="glass-label text-success">Validasi Judul</div>
                            <div class="glass-number text-success"><?= $stats['req_validasi'] ?? 0 ?></div>
                            <small class="text-muted">Menunggu Persetujuan</small>
                            <a href="app/modules/dosen/ta_validasi.php" class="btn btn-xs btn-outline-success btn-block mt-2">Buka Panel Validasi</a>
                            <i class="fas fa-check-double glass-icon"></i>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6 mb-4">
                        <div class="glass-card">
                            <div class="glass-label">Menu Cepat</div>
                            <a href="app/modules/dosen/ta_bimbingan.php" class="btn btn-sm btn-outline-info btn-block mb-2">
                                <i class="fas fa-comments mr-1"></i> Bimbingan
                            </a>
                            <a href="app/modules/dosen/pkpa.php" class="btn btn-sm btn-outline-warning btn-block">
                                <i class="fas fa-user-md mr-1"></i> PKPA
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            

        </div>
    </section>
</div>

<script>
    // Script Jam Realtime
    setInterval(function() {
        var now = new Date();
        var h = now.getHours().toString().padStart(2, '0');
        var m = now.getMinutes().toString().padStart(2, '0');
        document.getElementById('realtime-clock').innerText = h + ":" + m;
    }, 1000);
</script>

<?php include __DIR__ . '/views/layout/footer.php'; ?>