<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Pendaftaran SMAK</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
</head>
<style>
  .badge {
    font-size: 0.9rem;
    font-weight: bold;
    width: 22px;
    height: 22px;
    display: inline-block;
    text-align: center;
    color: white;
    background-color: red;
    border-radius: 50%;
    line-height: 22px;
  }

  .badge.success {
    background-color: green;
  }
</style>

<body class="bg-[rgb(150,24,45)] min-h-screen flex items-center justify-center py-10">
  <div class="w-full max-w-4xl bg-white shadow-xl rounded-lg p-8">
    <h2 class="text-3xl font-bold text-center text-[rgb(150,24,45)] mb-6">Daftar Akun</h2>
    <form action="simpan.php" method="POST" id="formDaftarAkun"
      class="max-w-xl mx-auto bg-white p-6 shadow rounded">

      <!-- Nama -->
      <div class="mb-4">
        <label class="block mb-1 text-sm font-medium">Nama Lengkap</label>
        <input type="text" name="nama" class="border p-2 w-full rounded" placeholder="Nama Lengkap" required>
      </div>

      <!-- Username -->
      <div class="mb-4">
        <label class="block mb-1 text-sm font-medium">Username</label>
        <input type="text" name="username" class="border p-2 w-full rounded" placeholder="Username" required>
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="block mb-1 text-sm font-medium">Password</label>
        <input type="password" name="password" id="password" class="border p-2 w-full rounded" placeholder="Password"
          required>

        <!-- Keterangan Syarat Password -->
        <div class="mt-2 text-sm text-gray-600 space-y-1" id="passwordHelp">
          <div id="length" class="flex items-center"><span class="badge">❌</span>&nbsp;Minimal 8 karakter</div>
          <div id="number" class="flex items-center"><span class="badge">❌</span>&nbsp;Mengandung angka</div>
          <div id="uppercase" class="flex items-center"><span class="badge">❌</span>&nbsp;Huruf besar (A-Z)</div>
          <div id="lowercase" class="flex items-center"><span class="badge">❌</span>&nbsp;Huruf kecil (a-z)</div>
        </div>
      </div>

      <!-- Konfirmasi Password -->
      <div class="mb-6">
        <label class="block mb-1 text-sm font-medium">Konfirmasi Password</label>
        <input type="password" name="konfirmasi_password" class="border p-2 w-full rounded"
          placeholder="Ulangi Password" required>
      </div>

      <!-- Tombol Submit -->
      <button type="submit"
        class="w-full bg-[rgb(150,24,45)] hover:bg-red-800 text-white font-semibold py-2 px-4 rounded">
        Daftar
      </button>

      <!-- Tautan Login -->
      <p class="mt-4 text-center text-sm text-gray-700">
        Sudah punya akun?
        <a href="login.php" class="text-[rgb(150,24,45)] font-semibold hover:underline">Login</a>
      </p>
    </form>

  </div>
  <script>
    const passwordInput = document.getElementById("password");
    const criteria = {
      length: document.getElementById("length"),
      number: document.getElementById("number"),
      uppercase: document.getElementById("uppercase"),
      lowercase: document.getElementById("lowercase")
    };

    passwordInput.addEventListener("input", function () {
      const val = passwordInput.value;

      // Panjang minimal 8
      if (val.length >= 8) {
        updateBadge(criteria.length, true);
      } else {
        updateBadge(criteria.length, false);
      }

      // Mengandung angka
      updateBadge(criteria.number, /\d/.test(val));

      // Huruf besar
      updateBadge(criteria.uppercase, /[A-Z]/.test(val));

      // Huruf kecil
      updateBadge(criteria.lowercase, /[a-z]/.test(val));
    });

    function updateBadge(element, isValid) {
      const badge = element.querySelector('.badge');
      badge.textContent = isValid ? '✔️' : '❌';
      badge.classList.toggle('success', isValid);
    }
  </script>
</body>

</html>



</body>

</html>