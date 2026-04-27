<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
        }

         .card-register {
            max-width: 420px;
            margin: 80px auto;
            padding: 25px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="card-register">

    <h3 class="title">Register Akun</h3>

    <!-- FORM REGISTER -->
    <form method="POST" action="/register">
        @csrf

        <div class="mb-2">
            <label>Nama Lengkap</label>
            <input type="text" name="NamaLengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="Username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="Password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <!-- AUTO ROLE PEMINJAM -->
        <input type="hidden" name="role" value="peminjam">

        <button class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">
        Sudah punya akun? <a href="/">Login</a>
    </p>

</div>

</body>
</html>