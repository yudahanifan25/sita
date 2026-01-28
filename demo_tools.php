<?php
// demo_tools.php
// PANEL SIMULASI SISTEM SITA (DEMO MODE) - FIXED VERSION
// V3.1 - Fixed SQL Column Error (file_draft_pdf)

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/core/mahasiswa.php'; 

requireLogin();
$user = currentUser();

// =================================================================
// 🔒 SECURITY LAYER: WHITE LIST PROTECTION
// =================================================================
$allowed_emails = [
    'mhs_s1@demo.com', 
    'mhs_profesi@demo.com'
];

if (!in_array($user['email'], $allowed_emails)) {
    die("
        <body style='background:#050a14; color:#ff4757; display:flex; justify-content:center; align-items:center; height:100vh; font-family:sans-serif; text-align:center;'>
            <div style='border:1px solid #ff4757; padding:40px; border-radius:4px; background:rgba(255, 71, 87, 0.1); box-shadow:0 0 30px rgba(255, 71, 87, 0.1); max-width:600px;'>
                <h1 style='font-size:2rem; margin-bottom:10px; letter-spacing:2px;'>AKSES DIBATASI</h1>
                <p style='color:#ccc; line-height:1.6;'>Fitur <strong>Panel Simulasi</strong> dinonaktifkan untuk akun Pengguna Riil.<br>Halaman ini merupakan alat bantu demonstrasi teknis yang dibatasi.</p>
                <div style='margin-top:30px;'>
                    <a href='index.php' style='color:#fff; text-decoration:none; border:1px solid #fff; padding:10px 20px; text-transform:uppercase; font-size:0.8rem; letter-spacing:1px; transition:0.3s;'>Kembali ke Dashboard</a>
                </div>
            </div>
        </body>
    ");
}

// =================================================================
// DATA INITIALIZATION
// =================================================================
$mhs = getMahasiswaByUser($conn, $user['id']);
$mhs_id = $mhs['id'];
$mode = $mhs['jenis_kegiatan']; // 'TA' atau 'PKPA'

// =================================================================
// 🛠️ BACKEND CONTROLLER
// =================================================================

// --- LOGIKA TUGAS AKHIR (S1) ---
if ($mode == 'TA') {
    // 1. Reset Data
    if (isset($_POST['action']) && $_POST['action'] == 'reset_s1') {
        $tables = ['ta_bimbingan_log', 'ta_seminar', 'ta_plagiasi', 'ta_cbt', 'ta_pengajuan_judul'];
        foreach ($tables as $tbl) { $conn->query("DELETE FROM $tbl WHERE mahasiswa_id = $mhs_id"); }
        $conn->query("UPDATE ta_pembimbing SET status_personal='menunggu' WHERE mahasiswa_id = $mhs_id");
        echo "success"; exit;
    }
    // 2. Persetujuan Judul
    if (isset($_POST['action']) && $_POST['action'] == 'inject_judul') {
        $judul = "Implementasi Algoritma Neural Network pada Sistem Informasi Akademik FMIPA UNIGA";
        $latar = "Penelitian ini bertujuan untuk mengoptimalkan proses akademik menggunakan kecerdasan buatan dalam efisiensi pengelolaan data.";
        $conn->query("DELETE FROM ta_pengajuan_judul WHERE mahasiswa_id = $mhs_id");
        $stmt = $conn->prepare("INSERT INTO ta_pengajuan_judul (mahasiswa_id, judul_usulan, latar_belakang, status, created_at) VALUES (?, ?, ?, 'diterima', NOW())");
        $stmt->bind_param("iss", $mhs_id, $judul, $latar); $stmt->execute();
        $conn->query("UPDATE ta_pembimbing SET status_personal='disetujui' WHERE mahasiswa_id = $mhs_id");
        echo "success"; exit;
    }
    // 3. Generasi Log Bimbingan
    if (isset($_POST['action']) && $_POST['action'] == 'inject_bimbingan') {
        $qD = $conn->query("SELECT dosen_id FROM ta_pembimbing WHERE mahasiswa_id = $mhs_id");
        while($d = $qD->fetch_assoc()) {
            for($i=1; $i<=8; $i++) {
                $tgl = date('Y-m-d', strtotime("-".(10-$i)." days"));
                $sql = "INSERT INTO ta_bimbingan_log (mahasiswa_id, dosen_id, tanggal_bimbingan, topik, hasil_diskusi, rencana_lanjutan, status) VALUES ($mhs_id, {$d['dosen_id']}, '$tgl', 'Konsultasi Bab $i (Simulasi)', 'Revisi telah diperbaiki sesuai arahan.', 'Lanjut ke tahap berikutnya', 'disetujui')";
                $conn->query($sql);
            }
        }
        echo "success"; exit;
    }
    // 4. Validasi Kelulusan (FIXED: Added file_draft_pdf and file_manuscript)
    if (isset($_POST['action']) && $_POST['action'] == 'inject_lulus') {
        $conn->query("DELETE FROM ta_seminar WHERE mahasiswa_id = $mhs_id");
        
        // Insert Proposal (SUP)
        // Perhatikan penambahan file_draft_pdf
        $conn->query("INSERT INTO ta_seminar 
            (mahasiswa_id, jenis_sidang, judul_final, file_draft_docx, file_draft_pdf, file_ppt, file_manuscript, syarat_admin, status, nilai_akhir) 
            VALUES 
            ($mhs_id, 'proposal', 'Draft Proposal Final', 'demo_proposal.docx', 'demo_proposal.pdf', 'demo_ppt.pptx', 'demo_jurnal.pdf', 'syarat_admin.pdf', 'selesai', 85)");
            
        // Insert Skripsi (SHP)
        // Perhatikan penambahan file_draft_pdf
        $conn->query("INSERT INTO ta_seminar 
            (mahasiswa_id, jenis_sidang, judul_final, file_draft_docx, file_draft_pdf, file_ppt, file_manuscript, syarat_admin, status, nilai_akhir) 
            VALUES 
            ($mhs_id, 'skripsi', 'Skripsi Final', 'demo_skripsi.docx', 'demo_skripsi.pdf', 'demo_ppt_akhir.pptx', 'demo_jurnal_akhir.pdf', 'syarat_akhir.pdf', 'selesai', 90)");
            
        echo "success"; exit;
    }
}

// --- LOGIKA PROFESI (PKPA) ---
if ($mode == 'PKPA') {
    if (isset($_POST['action']) && $_POST['action'] == 'reset_pkpa') {
        $conn->query("DELETE FROM pkpa_tahap WHERE mahasiswa_id = $mhs_id"); echo "success"; exit;
    }
    if (isset($_POST['action']) && $_POST['action'] == 'inject_pkpa_aktif') {
        $conn->query("INSERT INTO pkpa_tahap (mahasiswa_id, tempat_pkpa, periode, status) VALUES ($mhs_id, 'RSUD dr. Slamet Garut', 'Januari 2026', 'aktif')"); echo "success"; exit;
    }
    if (isset($_POST['action']) && $_POST['action'] == 'inject_pkpa_lulus') {
        $conn->query("UPDATE pkpa_tahap SET status='selesai', nilai_akhir=88 WHERE mahasiswa_id = $mhs_id AND status='aktif'"); echo "success"; exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANEL SIMULASI | SITA UNIGA</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --neon-blue: #00f3ff;
            --neon-purple: #bc13fe;
            --success: #00ff9d;
            --danger: #ff4757;
            --dark-bg: #050a14;
            --panel-bg: rgba(10, 20, 35, 0.95);
            --border: rgba(0, 243, 255, 0.3);
        }
        
        body {
            background: var(--dark-bg);
            background-image: radial-gradient(circle at 50% 50%, #112240 0%, #050a14 100%);
            color: var(--neon-blue);
            font-family: 'Rajdhani', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        /* Sci-Fi Grid Background */
        body::before {
            content: "";
            position: absolute; top: 0; left: 0; width: 200%; height: 200%;
            background-image: 
                linear-gradient(rgba(0, 243, 255, 0.03) 1px, transparent 1px), 
                linear-gradient(90deg, rgba(0, 243, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            transform: perspective(600px) rotateX(60deg);
            animation: gridMove 40s linear infinite;
            opacity: 0.5; z-index: -1;
        }
        @keyframes gridMove { from { background-position: 0 0; } to { background-position: 0 120px; } }

        /* Main Container */
        .interface-container {
            width: 95%; max-width: 1200px;
            display: flex; gap: 30px;
            padding: 30px;
            border: 1px solid var(--border);
            background: var(--panel-bg);
            box-shadow: 0 0 50px rgba(0, 243, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            /* Sudut Terpotong Sci-Fi */
            clip-path: polygon(
                0 0, 
                100% 0, 
                100% calc(100% - 30px), 
                calc(100% - 30px) 100%, 
                0 100%
            );
        }
        
        /* Decoration Lines */
        .scan-line {
            position: absolute; top: 0; left: 0; width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), transparent);
            opacity: 0.5; animation: scan 4s ease-in-out infinite;
        }
        @keyframes scan { 0% { top: 0; } 50% { top: 100%; } 100% { top: 0; } }

        /* LEFT PANEL: CONTROLS */
        .control-panel { flex: 1.2; padding-right: 20px; border-right: 1px solid rgba(255,255,255,0.05); }
        
        .panel-header h1 {
            font-size: 2rem; letter-spacing: 2px; margin: 0; color: #fff;
            text-shadow: 0 0 10px rgba(0, 243, 255, 0.5);
        }
        .panel-subtitle { 
            font-family: 'Roboto Mono', monospace; color: #88c0d0; font-size: 0.8rem; margin-top: 5px; margin-bottom: 25px;
        }

        .status-box {
            display: flex; justify-content: space-between;
            background: rgba(0, 243, 255, 0.05);
            border-left: 3px solid var(--neon-blue);
            padding: 15px; margin-bottom: 30px;
            font-family: 'Roboto Mono', monospace; font-size: 0.8rem; color: #fff;
        }
        .status-box span { color: var(--neon-blue); font-weight: bold; }

        .section-header {
            color: #fff; font-size: 1rem; letter-spacing: 1.5px;
            margin: 25px 0 15px 0; display: flex; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 5px;
        }
        .section-header i { margin-right: 10px; color: var(--neon-purple); }

        /* BUTTONS */
        .btn-sim {
            width: 100%; padding: 15px 20px; margin-bottom: 12px;
            background: linear-gradient(90deg, rgba(255,255,255,0.02) 0%, transparent 100%);
            border: 1px solid rgba(255,255,255,0.1);
            color: #a8b2d1;
            font-family: 'Rajdhani', sans-serif; font-size: 1.1rem; font-weight: 600;
            text-align: left; cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: space-between;
        }
        
        .btn-sim:hover {
            background: rgba(0, 243, 255, 0.1);
            border-color: var(--neon-blue);
            color: #fff;
            padding-left: 25px;
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.1);
        }

        .btn-sim i { font-size: 1.1rem; color: var(--neon-blue); }
        
        /* Reset Button Specifics */
        .btn-reset { border-color: rgba(255, 71, 87, 0.3); }
        .btn-reset i { color: var(--danger); }
        .btn-reset:hover { 
            background: rgba(255, 71, 87, 0.1); 
            border-color: var(--danger); 
            color: #fff; 
            box-shadow: 0 0 15px rgba(255, 71, 87, 0.2); 
        }

        /* RIGHT PANEL: TERMINAL */
        .terminal-panel {
            flex: 1; background: #080c14; border: 1px solid rgba(255,255,255,0.1);
            height: 500px; padding: 20px; overflow-y: auto;
            font-family: 'Roboto Mono', monospace; font-size: 0.8rem;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.8);
        }
        
        .log-entry { margin-bottom: 8px; border-bottom: 1px dashed rgba(255,255,255,0.05); padding-bottom: 4px; animation: slideIn 0.3s forwards; }
        .log-time { color: #555; margin-right: 10px; }
        .log-sys { color: #88c0d0; } 
        .log-ok { color: var(--success); } 
        .log-err { color: var(--danger); }
        
        @keyframes slideIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }

        .btn-back {
            display: inline-block; margin-top: 30px;
            color: var(--neon-blue); text-decoration: none; font-weight: 600;
            font-size: 0.9rem; letter-spacing: 1px;
            border-bottom: 1px solid transparent; transition:0.3s;
        }
        .btn-back:hover { border-color: var(--neon-blue); text-shadow: 0 0 10px var(--neon-blue); }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #050a14; }
        ::-webkit-scrollbar-thumb { background: #333; }
        ::-webkit-scrollbar-thumb:hover { background: var(--neon-blue); }

        @media (max-width: 900px) {
            .interface-container { flex-direction: column; height: auto; padding: 20px; }
            .terminal-panel { height: 250px; }
            .control-panel { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; padding-right: 0; }
        }
    </style>
</head>
<body>

    <div class="interface-container">
        <div class="scan-line"></div>
        
        <div class="control-panel">
            <div class="panel-header">
                <h1>PANEL SIMULASI SISTEM</h1>
                <div class="panel-subtitle">SITA ACADEMIC DEMONSTRATION MODULE v3.1</div>
            </div>

            <div class="status-box">
                <div>PENGGUNA: <span><?= strtoupper($user['nama']) ?></span></div>
                <div>PROGRAM: <span><?= $mode == 'TA' ? 'SARJANA (S1)' : 'PROFESI' ?></span></div>
                <div style="color:var(--success)">● ONLINE</div>
            </div>

            <?php if ($mode == 'TA'): ?>
                <div class="section-header"><i class="fas fa-database"></i> MANAJEMEN DATA</div>
                <button class="btn-sim btn-reset" onclick="exec('reset_s1', 'Memulai inisialisasi ulang basis data...', 'Pembersihan data selesai. Sistem siap.')">
                    <span>[RESET] BERSIHKAN DATA SISTEM</span>
                    <i class="fas fa-trash-alt"></i>
                </button>

                <div class="section-header"><i class="fas fa-project-diagram"></i> SIMULASI ALUR AKADEMIK</div>
                <button class="btn-sim" onclick="exec('inject_judul', 'Memproses validasi judul...', 'Judul Disetujui. Status Dosen: Menunggu.')">
                    <span>1. PERSETUJUAN JUDUL OTOMATIS</span>
                    <i class="fas fa-check-circle"></i>
                </button>

                <button class="btn-sim" onclick="exec('inject_bimbingan', 'Generasi data log bimbingan...', 'Log Bimbingan Berhasil Digenerate.')">
                    <span>2. GENERASI LOG BIMBINGAN LENGKAP</span>
                    <i class="fas fa-list-ol"></i>
                </button>

                <button class="btn-sim" style="border-color: var(--neon-purple); color: #d08aff;" onclick="exec('inject_lulus', 'Validasi status seminar...', 'Status Kelulusan Tersimpan.')">
                    <span>3. VALIDASI KELULUSAN SEMINAR</span>
                    <i class="fas fa-award"></i>
                </button>
            <?php endif; ?>

            <?php if ($mode == 'PKPA'): ?>
                <div class="section-header"><i class="fas fa-briefcase-medical"></i> PROTOKOL PROFESI</div>
                <button class="btn-sim btn-reset" onclick="exec('reset_pkpa', 'Menghapus data riwayat PKPA...', 'Data PKPA Direset.')">
                    <span>[RESET] HAPUS DATA PKPA</span>
                    <i class="fas fa-undo"></i>
                </button>
                <button class="btn-sim" onclick="exec('inject_pkpa_aktif', 'Inisialisasi tahap PKPA...', 'Status Aktif: RSUD dr. Slamet.')">
                    <span>MULAI KEGIATAN PKPA (RSUD)</span>
                    <i class="fas fa-hospital-user"></i>
                </button>
                <button class="btn-sim" style="border-color: var(--neon-purple); color: #d08aff;" onclick="exec('inject_pkpa_lulus', 'Finalisasi penilaian...', 'PKPA Selesai. Nilai Tersimpan.')">
                    <span>PENYELESAIAN & PENILAIAN PKPA</span>
                    <i class="fas fa-clipboard-check"></i>
                </button>
            <?php endif; ?>

            <div style="text-align: center;">
                <a href="index.php" class="btn-back"><i class="fas fa-chevron-left mr-2"></i> KEMBALI KE DASHBOARD UTAMA</a>
            </div>
        </div>

        <div class="terminal-panel" id="terminal">
            <div style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; margin-bottom: 15px; color: var(--neon-blue); font-weight:bold;">
                <i class="fas fa-terminal mr-2"></i> LOG AKTIVITAS SISTEM
            </div>
            <div id="logContent">
                <div class="log-entry"><span class="log-time">[<?= date('H:i:s') ?>]</span> <span class="log-sys">Sistem simulasi siap. Menunggu input...</span></div>
                <div class="log-entry"><span class="log-time">[<?= date('H:i:s') ?>]</span> <span class="log-sys">Koneksi database terverifikasi. User ID: <?= $user['id'] ?></span></div>
            </div>
        </div>

    </div>

    <script>
        function addLog(msg, type='sys') {
            const container = document.getElementById('logContent');
            const time = new Date().toLocaleTimeString([], { hour12: false });
            let colorClass = 'log-sys';
            if(type==='ok') colorClass = 'log-ok';
            if(type==='err') colorClass = 'log-err';
            
            const html = `<div class="log-entry"><span class="log-time">[${time}]</span> <span class="${colorClass}">${msg}</span></div>`;
            container.insertAdjacentHTML('beforeend', html);
            
            const term = document.getElementById('terminal'); 
            term.scrollTop = term.scrollHeight;
        }

        function exec(act, startMsg, endMsg) {
            addLog('Memproses: ' + startMsg, 'sys');
            const fd = new FormData(); fd.append('action', act);
            
            fetch('demo_tools.php', { method: 'POST', body: fd })
            .then(r => r.text()).then(d => {
                if(d.trim()==='success') {
                    setTimeout(() => {
                        addLog('BERHASIL: ' + endMsg, 'ok');
                        Swal.fire({ 
                            title: 'PROSES SELESAI', 
                            text: endMsg, 
                            icon: 'success', 
                            background: '#0a1428', 
                            color: '#fff', 
                            confirmButtonColor: '#00f3ff', 
                            timer: 2000, 
                            showConfirmButton: false, 
                            toast: true, 
                            position: 'top-end' 
                        });
                    }, 800);
                } else { addLog('ERROR: GAGAL MEMPROSES PERMINTAAN. ' + d, 'err'); }
            }).catch(e => addLog('KRITIS: KONEKSI TERPUTUS. ' + e, 'err'));
        }
    </script>
</body>
</html>