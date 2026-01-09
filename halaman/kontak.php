<?php
session_start();
include('../template/navbar.php');
include '../config/koneksi.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil input dari form
    $id     = $_POST['id'] ?? '';
    $nama_depan     = $_POST['nama_depan'] ?? '';
    $nama_belakang  = $_POST['nama_belakang'] ?? '';
    $email          = $_POST['email'] ?? '';
    $no_hp          = $_POST['no_hp'] ?? '';
    $pesan          = $_POST['pesan'] ?? '';

    // Gabungkan nama lengkap
    $nama = trim($nama_depan . ' ' . $nama_belakang);

    // Validasi sederhana
    if ($nama && $email && $no_hp && $pesan) {
        $stmt = $connt->prepare("INSERT INTO pesan_user (id,nama_depan,nama_belakang, email, no_hp, pesan) VALUES (?, ?, ?, ?,?,?)");
        if (!$stmt) {
            die("Prepare gagal: " . $connt->error);
        }

        $stmt->bind_param("isssss", $id,$nama_depan,$nama_belakang, $email, $no_hp, $pesan);
        if ($stmt->execute()) {
            echo "<script>alert('Pesan berhasil dikirim!'); window.location.href='kontak.php';</script>";
        } else {
            echo "Gagal menyimpan: " . $stmt->error;
        }
    } else {
        echo "Semua field wajib diisi.";
    }
}
?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  .contact-container {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(157, 226, 105, 0.1);
    }

    .contact-left {
      background: #004f39;
      color: white;
      padding: 40px;
    }

    .contact-left h3 {
      font-weight: bold;
    }
    .contact-left p {
      font-size: 14px;
      margin-bottom: 30px;
    }

    .contact-left .info-item {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .contact-left .info-item i {
      font-size: 20px;
      margin-right: 15px;
    }

    .contact-right {
      background: white;
      padding: 40px;
    }

    .contact-right input,
    .contact-right textarea {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-send {
      background-color: #004f39;
      color: white;
      border-radius: 10px;
      padding: 12px 20px;
      transition: 0.3s;
    }

    .map-container {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }
    .contact-hero {
    height: 200px; 
    background-image:  url('../images/sepintas1.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 80px;
    padding: 10px 0;
  }

  .contact-hero h1 {
    font-size: 1.8rem; /* kecilkan ukuran font */
    margin-bottom: 5px;
  }

  .contact-hero p {
    font-size: 0.9rem; /* kecilkan paragraf */
    margin: 0;
  }
  </style>
  <!-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> -->

<div class="contact-hero">
  <div class="text-center text-black">
  <h1 class="fw-bold">Hubungi Kami</h1>
<p>Kami siap membantu Anda. Untuk pertanyaan, atau saran, jangan ragu menghubungi kami.</p>
  </div>
</div>

<div class="container-fluid px-0">
  <div class="map-container" style="width: 100%; height: 400px;">
    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d63442.770365528544!2d108.28265885156635!3d-6.371633816241769!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMjEnMDAuMyJTIDEwOMKwMjEnMjguNSJF!5e0!3m2!1sid!2sid!4v1748393992805!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</div>

<section class="py-5">
  <div class="container">
    <div class="row contact-container">
      <div class="col-md-5 contact-left">
        <h3>Contact Us</h3>
        <p>We provide solutions for your business needs. Don’t worry, we won't spam.</p>
        <div class="info-item">
          <i class="fas fa-envelope"></i>
          <span>hello@sepintascafe.com</span>
        </div>
        <div class="info-item">
          <i class="fas fa-phone"></i>
          <span>+62 812-3456-7890</span>
        </div>
        <div class="info-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>Jl. Raya Singaraja, Indramayu</span>
        </div>
      </div>

      <!-- Kanan: Form Kontak -->
      <div class="col-md-7 contact-right">
        <form method="POST" action="">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="nama_depan" placeholder="Nama Depan" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="nama_belakang" placeholder="Nama Belakang" required>
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>
            <div class="col-md-6">
              <input type="tel" class="form-control" name="no_hp" placeholder="Phone" required>
            </div>
            <div class="col-12">
              <textarea class="form-control" name="pesan" rows="4" placeholder="pesan" required></textarea>
              </div>
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-send">Kirim Pesan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
</section>
</body>
</html>