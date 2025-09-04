<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Pemetaan Sekolah</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #3498db, #2a5298);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            color: white;
        }

        .page-title {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        .login-box {
            background-color: #ffffffee;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            width: 320px;
            text-align: center;
            color: #333;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #1e3c72;
        }

        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background-color: #1e3c72;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .login-box button:hover {
            background-color: #5dade2; /* Biru muda saat hover */
        }

        .error-message {
            color: #e74c3c;
            margin-bottom: 10px;
        }

        .copyright {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="page-title">Pemetaan Sekolah Kecamatan Cilacap</div>

    <div class="login-box">
        <h2>Login</h2>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="error-message"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('auth/login'); ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <div class="copyright">
            &copy; <?= date('Y') ?> Pemetaan Sekolah Kecamatan Cilacap
        </div>
    </div>

</body>
</html>
