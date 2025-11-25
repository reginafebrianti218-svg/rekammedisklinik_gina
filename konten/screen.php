<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klinik Sehat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      overflow: hidden;
    }

    .hero {
      background: url('../klinik.png') no-repeat center center/cover;
      height: 100vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 40, 70, 0.7);
    }

    .content {
      position: relative;
      z-index: 2;
      text-align: center;
      animation: fadeIn 2s ease;
    }

    .content img {
      width: 120px;
      margin-bottom: 20px;
    }

    .content h1 {
      font-size: 3rem;
      font-weight: 600;
    }

    .content p {
      font-size: 1.2rem;
      margin-top: 10px;
      opacity: 0.9;
    }

    .btn-custom {
        background-color: #00213C;
      border: none;
      color: white;
      padding: 12px 28px;
      border-radius: 30px;
      margin-top: 25px;
      font-size: 1.1rem;
      transition: all 0.3s;
    }

    .btn-custom:hover {
      background-color: #0f3a5eff;
      transform: scale(1.05);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <section class="hero">
    <div class="overlay"></div>
    <div class="content">
      <img src="../kliniklogo.png" alt="Logo Klinik">
      <h1>Selamat Datang di Klinik Sehat</h1>
      <p>Memberikan Pelayanan Kesehatan Terbaik untuk Anda</p>
      <a href="../login.php" class="btn btn-custom">Masuk Sistem</a>
    </div>
  </section>

</body>
</html>
