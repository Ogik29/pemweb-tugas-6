<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .result-container {
            max-width: 500px;
            width: 100%;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 result-container">
                <div class="card">
                    <div class="card-body text-center">
                        <h2 class="card-title mb-4">Hasil Login</h2>
                        <?php
                        $valid_username = "ogik10";
                        $valid_password = "sandi123";

                        $username = $_POST['username'];
                        $password = $_POST['password'];

                        if ($username === $valid_username && $password === $valid_password) {
                            echo '<p>Login Berhasil King!</p>';
                        } else {
                            echo '<p>Login Gagal, Cobaken neh!</p>';
                        }
                        ?>
                        <a href="index.html" class="btn btn-primary mt-3">Kembali ke Halaman Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>