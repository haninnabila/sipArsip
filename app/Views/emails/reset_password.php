<!-- INI TIDAK JADI DIPAKAI, KARNA DEVELOVER PUSING 😩 -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #28514f, #52695eff);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .password-box {
            background: #f8f9fa;
            border-left: 4px solid #28514f;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .password {
            font-size: 24px;
            font-weight: bold;
            color: #28514f;
            letter-spacing: 2px;
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 5px;
            margin-top: 10px;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            color: #856404;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            background: #28514f;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Reset Password</h1>
            <p>sipArsip | Sistem Informasi Pengarispan SPJ BPDAS Barito</p>
        </div>
        
        <div class="content">
            <p>Halo <strong><?= esc($nama) ?></strong>,</p>
            <p>Password akun Anda telah direset oleh <strong><?= esc($adminName) ?></strong>.</p>
            
            <div class="password-box">
                <p style="margin: 0; font-weight: bold; color: #28514f;">Password Baru Anda:</p>
                <div class="password"><?= esc($password) ?></div>
            </div>
            
            <div class="warning">
                <strong>⚠️ Penting!</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Segera login dan ubah password Anda</li>
                    <li>Jangan bagikan password ini kepada siapapun</li>
                    <li>Simpan password ini di tempat yang aman</li>
                </ul>
            </div>
            
            <p><strong>Detail Akun:</strong></p>
            <ul>
                <li>Email: <?= esc($email) ?></li>
                <li>Nama: <?= esc($nama) ?></li>
            </ul>
            
            <center>
                <a href="<?= base_url('auth/login') ?>" class="btn">Login Sekarang</a>
            </center>
            
            <p style="margin-top: 30px; color: #6c757d; font-size: 14px;">
                Jika Anda tidak meminta reset password, segera hubungi administrator.
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> sipArsip © All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>