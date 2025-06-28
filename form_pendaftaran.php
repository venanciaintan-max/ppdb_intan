<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Pendaftaran SMAK</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <style>
    .step { display: none; }
    .step.active { display: block; }
    .selected { border: 2px solid rgb(150, 24, 45); background-color: #f3f4f6; }
  </style>
</head>
<body class="bg-[rgb(150,24,45)] min-h-screen flex items-center justify-center py-10">
  <div class="w-full max-w-4xl bg-white shadow-xl rounded-lg p-8">
    <h2 class="text-3xl font-bold text-center text-[rgb(150,24,45)] mb-6">Form Pendaftaran</h2>
    <form action="simpan.php" method="POST" enctype="multipart/form-data" id="formPendaftaran">

      <!-- STEP 1 -->
      <div class="step active" id="step1">
        <h3 class="text-xl font-semibold mb-6 text-center text-[rgb(150,24,45)]">1. Pilih Jalur Pendaftaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center" id="jalurContainer">
          <label class="block p-4 rounded-lg shadow cursor-pointer hover:shadow-lg transition-all bg-white" data-jalur="Zonasi">
            <input type="radio" name="jalur" value="Zonasi" class="hidden" required>
            <div class="text-4xl mb-2">📍</div>
            <div class="font-semibold">Zonasi</div>
            <div class="text-sm text-green-600 font-bold hidden pilih-indikator">✅ Terpilih</div>
          </label>
          <label class="block p-4 rounded-lg shadow cursor-pointer hover:shadow-lg transition-all bg-white" data-jalur="Prestasi">
            <input type="radio" name="jalur" value="Prestasi" class="hidden">
            <div class="text-4xl mb-2">🏅</div>
            <div class="font-semibold">Prestasi</div>
            <div class="text-sm text-green-600 font-bold hidden pilih-indikator">✅ Terpilih</div>
          </label>
          <label class="block p-4 rounded-lg shadow cursor-pointer hover:shadow-lg transition-all bg-white" data-jalur="Afirmasi">
            <input type="radio" name="jalur" value="Afirmasi" class="hidden">
            <div class="text-4xl mb-2">🤝</div>
            <div class="font-semibold">Afirmasi</div>
            <div class="text-sm text-green-600 font-bold hidden pilih-indikator">✅ Terpilih</div>
          </label>
        </div>

        <div id="zonasi-map-container" class="mt-6 hidden">
          <h4 class="text-[rgb(150,24,45)] font-semibold mb-2">Tentukan Lokasi Anda:</h4>
          <div id="map" class="h-64 rounded shadow"></div>
          <p class="mt-2 text-[rgb(150,24,45)]">Jarak ke SMAK Baleriwu Danga: <span id="distance"></span> km</p>
        </div>

        <div class="mt-6 text-right">
          <button type="button" class="next px-6 py-2 bg-[rgb(150,24,45)] text-white font-semibold rounded hover:bg-red-800">Lanjut</button>
        </div>
      </div>

      <!-- STEP 2 -->
      <div class="step" id="step2">
        <h3 class="text-xl font-semibold mb-4 text-[rgb(150,24,45)]">2. Data Diri</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="text" name="nama" placeholder="Nama Lengkap" class="border p-2 rounded" required>
          <input type="text" name="nisn" placeholder="NISN" class="border p-2 rounded" required>
          <input type="email" name="email" placeholder="Email" class="border p-2 rounded" required>
          <input type="text" name="no_hp" placeholder="Nomor HP" class="border p-2 rounded" required>
        </div>
        <div class="mt-6 flex justify-between">
          <button type="button" class="prev px-6 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Kembali</button>
          <button type="button" class="next px-6 py-2 bg-[rgb(150,24,45)] text-white rounded hover:bg-red-800">Lanjut</button>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="step" id="step3">
        <h3 class="text-xl font-semibold mb-4 text-[rgb(150,24,45)]">3. Alamat Domisili</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <select id="provinsi" name="provinsi" class="border p-2 rounded" required>
            <option value="">-- Pilih Provinsi --</option>
            <?php $provinsi = $conn->query("SELECT * FROM provinces"); while($p = $provinsi->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
            <?php endwhile; ?>
          </select>
          <select id="kabupaten" name="kabupaten" class="border p-2 rounded" required></select>
          <select id="kecamatan" name="kecamatan" class="border p-2 rounded" required></select>
          <select id="desa" name="desa" class="border p-2 rounded" required></select>
        </div>
        <div class="mt-6 flex justify-between">
          <button type="button" class="prev px-6 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Kembali</button>
          <button type="button" class="next px-6 py-2 bg-[rgb(150,24,45)] text-white rounded hover:bg-red-800">Lanjut</button>
        </div>
      </div>

      <!-- STEP 4 -->
      <div class="step" id="step4">
        <h3 class="text-xl font-semibold mb-4 text-[rgb(150,24,45)]">4. Berkas Tambahan</h3>

        <!-- Zonasi -->
        <div id="berkas-zonasi" class="jalur-berkas mb-6 hidden">
          <label class="block mb-2 font-medium">Upload KK (Kartu Keluarga)</label>
          <input type="file" name="kk" class="border p-2 w-full rounded" required>
        </div>

        <!-- Prestasi -->
        <div id="berkas-prestasi" class="jalur-berkas mb-6 hidden">
          <label class="block mb-2 font-medium">Upload Sertifikat Prestasi</label>
          <input type="file" name="sertifikat" class="border p-2 w-full rounded mb-3" required>
          <input type="text" name="nama_prestasi" placeholder="Nama Prestasi" class="border p-2 w-full rounded mb-3" required>
          <select name="tingkat_prestasi" class="border p-2 w-full rounded mb-3" required>
            <option value="">-- Pilih Tingkat --</option>
            <option value="Kabupaten">Kabupaten</option>
            <option value="Provinsi">Provinsi</option>
            <option value="Nasional">Nasional</option>
          </select>
          <input type="number" name="tahun_prestasi" placeholder="Tahun" class="border p-2 w-full rounded" required>
        </div>

        <!-- Afirmasi -->
        <div id="berkas-afirmasi" class="jalur-berkas mb-6 hidden">
          <label class="block mb-2 font-medium">Upload Kartu KIP/PKH</label>
          <input type="file" name="kip" class="border p-2 w-full rounded mb-3" required>
          <select name="jenis_bantuan" class="border p-2 w-full rounded mb-3" required>
            <option value="">-- Pilih Bantuan --</option>
            <option value="KIP">KIP</option>
            <option value="PKH">PKH</option>
            <option value="Lainnya">Lainnya</option>
          </select>
          <input type="text" name="nomor_kartu" placeholder="Nomor Kartu" class="border p-2 w-full rounded" required>
        </div>

        <div class="mt-6 flex justify-between">
          <button type="button" class="prev px-6 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Kembali</button>
          <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">Kirim Pendaftaran</button>
        </div>
      </div>
    </form>
  </div>

<script>
let current = 0;
let steps = $(".step");
const smakCoords = [-8.62844, 121.04844]; // Koordinat SMAK

$(".next").click(() => {
  steps.eq(current).removeClass("active");
  current++;
  steps.eq(current).addClass("active");
});
$(".prev").click(() => {
  steps.eq(current).removeClass("active");
  current--;
  steps.eq(current).addClass("active");
});

// Pilih Jalur (dengan highlight dan ✅)
$("#jalurContainer label").click(function () {
  $("#jalurContainer label").removeClass("selected");
  $("#jalurContainer .pilih-indikator").addClass("hidden");
  $(this).addClass("selected").find(".pilih-indikator").removeClass("hidden");

  const jalur = $(this).data("jalur");
  $(".jalur-berkas").hide();
  if (jalur === "Zonasi") {
    $("#berkas-zonasi").show();
    $("#zonasi-map-container").removeClass("hidden");
    setTimeout(initMap, 500);
  } else {
    $("#zonasi-map-container").addClass("hidden");
    if (jalur === "Prestasi") $("#berkas-prestasi").show();
    if (jalur === "Afirmasi") $("#berkas-afirmasi").show();
  }
});

// Leaflet Map
let map, userMarker;
function initMap() {
  if (!map) {
    map = L.map("map").setView(smakCoords, 13);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(map);
    L.marker(smakCoords).addTo(map).bindPopup("SMAK Baleriwu Danga").openPopup();
    map.on("click", function (e) {
      if (userMarker) map.removeLayer(userMarker);
      userMarker = L.marker(e.latlng).addTo(map).bindPopup("Lokasi Anda").openPopup();
      calculateDistance(e.latlng.lat, e.latlng.lng);
    });
  }
}
function calculateDistance(lat, lng) {
  const R = 6371;
  const dLat = toRad(smakCoords[0] - lat);
  const dLng = toRad(smakCoords[1] - lng);
  const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat)) * Math.cos(toRad(smakCoords[0])) * Math.sin(dLng / 2) ** 2;
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  const d = R * c;
  $("#distance").text(d.toFixed(2));
}
function toRad(val) { return val * Math.PI / 180; }

// Wilayah
$('#provinsi').change(function () {
  $.get('get_regency.php', { id: $(this).val() }, function (data) {
    $('#kabupaten').html(data);
    $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
    $('#desa').html('<option value="">-- Pilih Desa --</option>');
  });
});
$('#kabupaten').change(function () {
  $.get('get_district.php', { id: $(this).val() }, function (data) {
    $('#kecamatan').html(data);
    $('#desa').html('<option value="">-- Pilih Desa --</option>');
  });
});
$('#kecamatan').change(function () {
  $.get('get_village.php', { id: $(this).val() }, function (data) {
    $('#desa').html(data);
  });
});
</script>
</body>
</html>
