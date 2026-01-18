<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard - Ruang Dosen IBI Kwik Kian Gie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32"
      href="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhqNDsRltXOVfCdtCt8bFyn9IJKZ109sGOuHX8ewHwSLZbew50bGEInBAHWIdv6RnYS4pjJCbY80sRMCcoszpM1Tt8PJ6NrgXUv-AK3TabWvpuv8DfYnmW9M5sY41bYBGPzkNTTe_Y6PJU/s600/Institut_Bisnis_Dan_Informatika_Kwik_Kian_Gie.png"
    >

    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <style>

      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Lexend Deca', sans-serif;
        background: linear-gradient(135deg, #0F2854, #1C4D8D);
        min-height: 100vh;
        padding: 24px;
      }

      .container {
        max-width: 1200px;
        margin: auto;
      }

      /* ================= HEADER ================= */
      .header {
        background: #0F2854;
        border-radius: 18px;
        padding: 22px 32px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #BDE8F5;
        box-shadow:  #0F2854;
      }

      .header h1 {
        font-size: 24px;
        font-weight: 700;
      }

      .user-info {
        display: flex;
        align-items: center;
        gap: 16px;
      }

      .user-info span {
        font-weight: 500;
        opacity: 0.9;
      }

      /* ================= BUTTON ================= */
      .btn {
        padding: 10px 22px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
      }

      .btn-logout {
        background: #4988C4;
        color: white;
      }

      .btn-logout:hover {
        background: #1C4D8D;
        transform: translateY(-2px);
      }

      /* ================= WELCOME ================= */
      .welcome-card {
        background: linear-gradient(135deg, #BDE8F5, #ffffff);
        border-radius: 20px;
        padding: 44px;
        margin-bottom: 28px;
        text-align: center;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      }

      .welcome-card h2 {
        color: #0F2854;
        font-size: 34px;
        font-weight: 700;
        margin-bottom: 10px;
      }

      .welcome-card p {
        color: #1C4D8D;
        font-size: 16px;
        max-width: 650px;
        margin: auto;
      }

      /* ================= MENU GRID ================= */
      .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 24px;
      }

      /* ===== CARD ===== */
      .menu-card {
        background: white;
        border-radius: 18px;
        padding: 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
        transition: all 0.35s ease;
        border-left: 6px solid #4988C4;
      }

      .menu-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 42px rgba(0,0,0,0.18);
        border-left-color: #0F2854;
      }

      /* ===== ICON ===== */
      .menu-icon {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: #BDE8F5;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .menu-icon img {
        width: 32px;
        height: 32px;
      }

      /* ===== TEXT ===== */
      .menu-content h3 {
        color: #0F2854;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
      }

      .menu-content p {
        color: #1C4D8D;
        font-size: 14px;
        line-height: 1.5;
      }

      </style>

</head>
<body class="font-sans">
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🏫 Ruang Dosen IBI Kwik Kian Gie</h1>
            <div class="user-info">
                <span>👩🏻‍🎓 {{ auth()->user()->nama }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2>Selamat Datang!</h2>
            <p>Selamat datang di sistem manajemen ruang dosen. Kelola jadwal, mahasiswa, dan materi kuliah Anda dengan mudah.</p>
        </div>

        <!-- Menu Grid -->
        <div class="menu-grid">

          <a href="{{ route('jadwal.index') }}" class="menu-card">
              <span class="material-symbols-rounded menu-icon">
                  calendar_month
              </span>
              <div class="menu-content">
                  <h3>Jadwal Kuliah</h3>
                  <p>Lihat dan kelola jadwal mengajar Anda</p>
              </div>
          </a>

          <a href="{{ route('mahasiswa.index') }}" class="menu-card">
               <span class="material-symbols-rounded menu-icon">
                  school
              </span>
              <div class="menu-content">
                  <h3>Data Mahasiswa</h3>
                  <p>Kelola data mahasiswa yang Anda ajar</p>
              </div>
          </a>

          <a href="{{ route('materi.index') }}" class="menu-card">
              <span class="material-symbols-rounded menu-icon">
                  menu_book
              </span>
              <div class="menu-content">
                  <h3>Materi Kuliah</h3>
                  <p>Upload dan kelola materi perkuliahan</p>
              </div>
          </a>

          <a href="{{ route('nilai.index') }}" class="menu-card">
              <span class="material-symbols-rounded menu-icon">
                  bar_chart
              </span>
              <div class="menu-content">
                  <h3>Nilai Mahasiswa</h3>
                  <p>Input dan kelola nilai mahasiswa</p>
              </div>
          </a>

</div>

</body>
</html>