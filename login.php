<?php
require_once __DIR__ . '/app/bootstrap.php';

// Redirect kalau sudah login
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input    = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? ''); 

    if ($input === '' || $_POST['password'] === '') {
        $error = 'Mohon lengkapi Username dan Password.';
    } else {
        $user = null;
        // 1. CEK MAHASISWA
        $stmt = $conn->prepare("SELECT u.id, u.nama, u.email, r.nama_role FROM mahasiswa m JOIN users u ON u.id = m.user_id JOIN roles r ON r.id = u.role_id WHERE m.npm = ? AND u.password = ? AND u.aktif = 1 LIMIT 1");
        $stmt->bind_param('ss', $input, $password); $stmt->execute(); $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) $user = $res->fetch_assoc();

        // 2. CEK DOSEN
        if (!$user) {
            $stmt = $conn->prepare("SELECT u.id, u.nama, u.email, r.nama_role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.nidn = ? AND u.password = ? AND u.aktif = 1 AND r.nama_role = 'dosen' LIMIT 1");
            $stmt->bind_param('ss', $input, $password); $stmt->execute(); $res = $stmt->get_result();
            if ($res && $res->num_rows === 1) $user = $res->fetch_assoc();
        }

        // 3. CEK USER LAIN
        if (!$user) {
            $stmt = $conn->prepare("SELECT u.id, u.nama, u.email, r.nama_role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? AND u.password = ? AND u.aktif = 1 LIMIT 1");
            $stmt->bind_param('ss', $input, $password); $stmt->execute(); $res = $stmt->get_result();
            if ($res && $res->num_rows === 1) $user = $res->fetch_assoc();
        }

        if ($user) {
            $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama'], 'email' => $user['email'], 'role' => $user['nama_role']];
            header('Location: index.php'); exit;
        } else {
            $error = 'Kombinasi User ID dan Kata Sandi tidak ditemukan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SITA FMIPA UNIGA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #003366; 
            background-image: url('https://fmipauniga.ac.id/wp-content/uploads/2025/03/DSC01984-scaled-1.jpg'); 
            background-size: cover;       
            background-position: center;  
            background-repeat: no-repeat;
            background-attachment: fixed; 
            
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(0, 51, 102, 0.8), rgba(0, 0, 0, 0.6));
            z-index: -1;
        }

        .login-container {
            background: #ffffff;
            width: 100%;
            max-width: 950px;
            height: 600px; 
            display: flex;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .login-left {
            flex: 1.1;
            background: url('https://fmipauniga.ac.id/wp-content/uploads/2025/03/DSC02017-scaled.jpg');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
        }
        
        .login-left::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(0,51,102,0.3), rgba(0,51,102,0.9));
        }

        .left-content { position: relative; z-index: 2; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .univ-logo { font-size: 3rem; margin-bottom: 15px; }
        .login-left h2 { font-weight: 700; font-size: 2.2rem; margin-bottom: 5px; }
        .login-left p { font-size: 1rem; opacity: 0.9; line-height: 1.5; font-weight: 300; margin-bottom: 0; }

        .login-right {
            flex: 0.9;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        /* LOGO STYLING */
        .brand-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        .brand-logo img {
            max-width: 80px;
            height: auto;
        }

        .login-header { margin-bottom: 25px; text-align: center; }
        .login-header h3 { margin: 0; color: #003366; font-weight: 700; font-size: 1.8rem; }
        .login-header small { color: #666; font-size: 0.95rem; }

        .form-group { margin-bottom: 20px; position: relative; }
        .form-control {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box;
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .form-control:focus {
            border-color: #003366;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
            outline: none;
        }
        .input-icon {
            position: absolute; left: 18px; top: 18px; color: #999; transition: 0.3s; font-size: 1.1rem;
        }
        .form-control:focus + .input-icon { color: #003366; }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: #003366;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
            margin-top: 10px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0, 51, 102, 0.2);
        }
        .btn-login:hover { background: #002244; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0, 51, 102, 0.3); }

        .alert-error {
            background: #ffebee; color: #c62828;
            padding: 12px; border-radius: 8px; font-size: 0.9rem;
            margin-bottom: 25px; border-left: 5px solid #c62828;
            display: flex; align-items: center;
        }
        .alert-error i { margin-right: 10px; font-size: 1.2rem; }

        .footer-wa {
            margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;
        }
        .btn-wa {
            display: inline-flex; align-items: center; justify-content: center;
            background-color: #25D366; color: #fff; 
            padding: 8px 15px; border-radius: 50px;
            text-decoration: none; font-size: 0.85rem; font-weight: 500;
            box-shadow: 0 2px 5px rgba(37, 211, 102, 0.3);
            transition: all 0.3s;
        }
        .btn-wa:hover { background-color: #128C7E; transform: scale(1.05); color: #fff; }
        .btn-wa i { font-size: 1.1rem; margin-right: 8px; }

        @media (max-width: 900px) {
            .login-container { flex-direction: column; height: auto; max-width: 450px; margin: 20px; }
            .login-left { display: none; }
            .login-right { padding: 40px 30px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-left">
            <div class="left-content">
                <div class="univ-logo"><i class="fas fa-graduation-cap"></i></div>
                <h2>SITA UNIGA</h2>
                <p>Sistem Informasi Tugas Akhir & Bimbingan PKPA<br>Fakultas MIPA Universitas Garut</p>
            </div>
        </div>

        <div class="login-right">
            <div class="brand-logo">
                <img src="public/assets/img/logo.png" alt="Logo UNIGA">
            </div>

            <div class="login-header">
                <h3>Selamat Datang</h3>
                <small>Silakan masuk ke akun Anda</small>
            </div>

            <?php if($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="NPM / NIDN / Email" required autocomplete="off">
                    <i class="fas fa-user input-icon"></i>
                </div>

                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Kata Sandi" required>
                    <i class="fas fa-lock input-icon"></i>
                </div>

                <button type="submit" class="btn-login">
                    Masuk Aplikasi
                </button>
            </form>

            <div class="footer-wa">
                <p style="margin-bottom: 10px; font-size: 0.8rem; color: #888;">Mengalami kendala teknis? Hubungi:</p>
                <a href="https://wa.me/6282277773637?text=Assalamualaikum%20Pak%20Yuda%2C%20saya%20%28Tuliskan%20NPM%20-%20Nama%29%20ada%20kendala%20di%20Sistem%20TA%20FMIPA%20%28Tuliskan%20Kendalanya%29%2C%20segera%20diproses." 
                   target="_blank" class="btn-wa">
                    <i class="fab fa-whatsapp"></i> STAFF IT: Yuda Hanifan Sabil
                </a>
            </div>
        </div>
    </div>

</body>
</html>