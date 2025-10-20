<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SMAK Baleriwu Danga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .brand-color {
            color: rgb(150, 24, 45);
        }

        .btn-brand {
            background-color: rgb(150, 24, 45);
            color: #fff;
        }

        .btn-brand:hover {
            background-color: rgb(120, 15, 35);
        }
    </style>
</head>

<body>

    <div class="login-container text-center">
        <img src="assets/logo/logo.png" alt="Logo SMAK" width="60" class="mb-3">
        <h4 class="brand-color fw-bold mb-4">SMAK BALERIWU DANGA</h4>

        <form action="proses_login.php" method="POST">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                    required>
                <label for="password">Password</label>
            </div>
            <div class="g-recaptcha mb-4" data-sitekey="6LeVh2orAAAAAKSYbs3xuG0-n3m7t3xppxzJbiMp"></div>
            <button type="submit" class="btn btn-brand w-100">Login</button>

            <div class="mt-3">
                <p class="mt-4 text-center text-sm text-gray-700">
                    Belum punya akun?
                    <a href="daftar.php" class="text-[rgb(150,24,45)] font-semibold hover:underline">Daftar</a>
                </p>
            </div>
        </form>
    </div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>

</html>