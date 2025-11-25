<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin | Klinik Sehat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2b4c6d9f4.js" crossorigin="anonymous"></script> <!-- ganti dengan kit ID kamu -->
  <style>
    body {
      background: url('klinik.png') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 40px 35px;
      width: 360px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(6px);
      animation: fadeIn 1.2s ease-in-out;
    }

    .login-card h3 {
      font-weight: 600;
      margin-bottom: 10px;
      color: #0d4a73;
    }

    .login-card p {
      font-size: 0.9rem;
    }

    .login-card p a {
      text-decoration: none;
      color: #0d4a73;
      font-weight: 500;
    }

    .login-card .form-control {
      border-radius: 10px;
      padding: 10px 15px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 15px 0;
    }

    .social-icons i {
      font-size: 22px;
      color: #0d4a73;
      cursor: pointer;
      transition: transform 0.2s, color 0.2s;
    }

    .social-icons i:hover {
      color: #0077b6;
      transform: scale(1.2);
    }

    .btn-login {
      background-color: #0d4a73;
      color: #fff;
      width: 100%;
      border-radius: 10px;
      padding: 10px;
      font-weight: 500;
      transition: background 0.3s ease;
    }

    .btn-login:hover {
      background-color: #08324d;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
      .login-card {
        width: 90%;
        padding: 30px 25px;
      }
    }
  </style>
</head>

<body>
  <div class="login-card text-center">
    <h3>Login Akun</h3>
  
    
    <form action="konten/backend/logincek.php" method="POST">
      <div class="mb-3">
        <input type="text" class="form-control" name="username" placeholder="Username" required autofocus>
      </div>
      <div class="mb-3">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
      </div>
      
      

      <button type="submit" class="btn btn-login" name="login">Login Sekarang</button>
    </form>
  </div>
</body>
</html>
