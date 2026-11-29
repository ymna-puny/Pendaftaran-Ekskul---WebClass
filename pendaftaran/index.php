<?php
$errors = [];
$nama = "";
$kelas = "";
$email = "";
$ekskul = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama   = trim($_POST["nama"] ?? "");
    $kelas  = trim($_POST["kelas"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $ekskul = trim($_POST["ekskul"] ?? "");

    // Validasi Wajib Isi & Panjang Minimal Nama
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (strlen($nama) < 3) {
        $errors[] = "Panjang minimal nama adalah 3 karakter.";
    }

    if ($kelas === "") {
        $errors[] = "Kelas wajib diisi.";
    }

    // Validasi Format Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if ($ekskul === "") {
        $errors[] = "Pilihan ekstrakurikuler wajib dipilih.";
    }

    // Jika tidak ada error, tandai sukses
    if (empty($errors)) {
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Ekstrakurikuler</title>
    <style>
        body {
            font-family: Arial, sans-serif; 
            background: #f4f4f9;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px; 
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            width: 100%;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            margin-bottom: 15px;
            background: #ffe6e6;
            padding: 10px;
            border-radius: 4px;
        }
        .result {
            background: #e6ffed;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            border: 1px solid #b7eb8f;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pendaftaran Ekstrakurikuler</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form dengan Pertahankan Input (Sticky Form) dan htmlspecialchars -->
    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Kelas:</label>
            <input type="text" name="kelas" value="<?php echo htmlspecialchars($kelas, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Pilihan Ekstrakurikuler:</label>
            <select name="ekskul">
                <option value="">-- Pilih Ekstrakurikuler --</option>
                <option value="Pramuka" <?php if($ekskul === "Pramuka") echo "selected"; ?>>Pramuka</option>
                <option type="text" value="Paskibra" <?php if($ekskul === "Paskibra") echo "selected"; ?>>Paskibra</option>
                <option value="Futsal" <?php if($ekskul === "Futsal") echo "selected"; ?>>Futsal</option>
                <option value="Voli" <?php if($ekskul === "Voli") echo "selected"; ?>>Voli</option>
                <option value="English Club" <?php if($ekskul === "English Club") echo "selected"; ?>>English Club</option>
                <option value="PMR(Palang Merah Remaja)" <?php if($ekskul === "PMR(Palang Merah Remaja)") echo "selected"; ?>>PMR(Palang Merah Remaja)</option>
                <option value="Rohis" <?php if($ekskul === "Rohis") echo "selected"; ?>>Rohis</option>
            </select>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <?php if ($sukses): ?>
        <div class="result">
            <h3>Ringkasan Pendaftaran:</h3>
            <!-- Tampilan hasil aman dari XSS menggunakan htmlspecialchars -->
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Kelas:</strong> <?php echo htmlspecialchars($kelas, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Ekstrakurikuler:</strong> <?php echo htmlspecialchars($ekskul, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>