{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'Perpustakaan Digital Kampus')</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

* { 
    box-sizing: border-box; 
}

/* Variabel untuk menyamakan warna & bentuk dengan gambar referensi */
:root {
    --bg-body: #F4F5F7;       /* Abu-abu sangat muda untuk background */
    --surface: #FFFFFF;       /* Putih bersih untuk kartu/tabel */
    --text-main: #1A1A1A;     /* Hitam pekat untuk judul/teks utama */
    --text-muted: #8E8E93;    /* Abu-abu untuk teks sekunder */
    --accent-green: #D4E573;  /* Hijau zaitun lembut (sesuai gambar) */
    --accent-green-hover: #C2D35B;
    --accent-green-text: #3A4A11;
    --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.04);
    --shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.08);
    --radius-card: 20px;      /* Sudut membulat besar */
    --radius-pill: 999px;     /* Sudut kapsul untuk tombol/badge */
}

/* ================= BODY ================= */
body { 
    font-family: 'Plus Jakarta Sans', sans-serif; 
    margin: 0; 
    color: var(--text-main); 
    background-color: var(--bg-body);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
}

/* ================= NAVBAR ================= */
nav { 
    background: var(--surface); 
    padding: 16px 40px; 
    display: flex; 
    height: 75px;
    align-items: center; 
    justify-content: space-between; 
    flex-wrap: wrap;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    position: sticky;
    top: 0;
    z-index: 100;
}

nav .brand { 
    color: var(--text-main); 
    font-weight: 700; 
    font-size: 20px; 
    letter-spacing: -0.5px;
}

nav ul { 
    list-style: none; 
    display: flex; 
    gap: 8px; 
    margin: 0; 
    padding: 0; 
}

nav ul li a { 
    color: var(--text-muted); 
    text-decoration: none; 
    padding: 8px 16px; 
    font-size: 14px;
    font-weight: 600;
    border-radius: var(--radius-pill);
    transition: all 0.2s ease;
}

nav ul li a:hover { 
    color: var(--text-main);
    background: var(--bg-body);
}

nav ul li a.active { 
    color: var(--text-main); 
    background: var(--bg-body);
    font-weight: 700; 
    border-bottom: none; /* Menghapus garis bawah */
}

/* Navbar User & Buttons */
.navbar-user { 
    display: flex; 
    align-items: center; 
    gap: 12px; 
    color: var(--text-muted); 
    font-size: 14px; 
}

.navbar-user span { 
    color: var(--text-muted); 
    font-size: 14px; 
    font-weight: 500;
}

.btn-profile { 
    color: var(--text-main); 
    background: var(--bg-body);
    text-decoration: none; 
    font-size: 14px; 
    font-weight: 600;
    padding: 8px 16px; 
    border-radius: var(--radius-pill); 
    border: none; 
    transition: all 0.2s ease;
}

.btn-profile:hover, 
.btn-profile.active { 
    background: var(--accent-green); 
    color: var(--accent-green-text); 
}

.btn-logout, 
nav .btn-logout { 
    background: transparent; 
    border: none; 
    color: var(--text-muted); 
    padding: 8px 16px; 
    border-radius: var(--radius-pill); 
    cursor: pointer; 
    font-size: 14px; 
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-logout:hover, 
nav .btn-logout:hover { 
    background: #FEE2E2; 
    color: #DC2626; 
}

/* ================= MAIN CONTENT ================= */
main { 
    max-width: 1200px;
    margin: 0 auto; 
    
}

/* ================= TABLE ================= */
table { 
    border-collapse: separate; 
    border-spacing: 0;
    width: 100%; 
    margin-top: 0px; 
    background: var(--surface);
    border-radius: var(--radius-card);
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    margin: 0 auto;
}

th, td { 
    padding: 16px 24px; 
    text-align: left; 
    border-bottom: 1px solid #F0F0F0; 
    font-size: 14px;
}

th {
    background: var(--surface);
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-muted);
}

tbody tr:last-child td {
    border-bottom: none;
}

td:last-child {
  white-space: nowrap;
}

tbody tr {
    transition: background 0.2s ease;
}

tbody tr:hover {
    background: #FAFAFB;
}

/* ================= ALERTS ================= */
.alert-success { 
    background: var(--accent-green); 
    color: var(--accent-green-text); 
    padding: 16px 24px; 
    border-radius: 15px;
    margin-bottom: 24px; 
    margin-top: 24px; 
    font-weight: 600;
}

.alert-error { 
    background: #FEE2E2; 
    color: #991B1B; 
    padding: 16px 24px; 
    border-radius: 15px; 
    margin-bottom: 24px; 
    margin-top: 24px; 
    font-weight: 600;
}

/* ================= BADGES ================= */
.badge { 
    display: inline-flex; 
    align-items: center;
    padding: 6px 14px; 
    border-radius: var(--radius-pill); 
    font-size: 13px; 
    font-weight: 600; 
}

.badge-dipinjam { 
    background: #FFF4E5; 
    color: #B45309; 
}

.badge-dikembalikan { 
    background: var(--accent-green); 
    color: var(--accent-green-text); 
}

.badge-terlambat { 
    background: #FEE2E2; 
    color: #991B1B; 
}

/* ================= BUTTONS ================= */
.btn-edit {
    display: inline-flex;
    height: 25px;
    align-items: center;
    justify-content: center;
    margin-top: 10px; 
    padding: 5px 15px; 
    background: var(--text-main); 
    color: #fff; 
    text-decoration: none; 
    border-radius: var(--radius-pill); 
    border: none; 
    cursor: pointer; 
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    line-height: 15px;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-soft);
}
.btn-detail {
    display: inline-flex;
    height: 25px;
    align-items: center;
    justify-content: center;
    margin-top: 10px; 
    padding: 5px 15px; 
    background: var(--text-main); 
    color: #fff; 
    text-decoration: none; 
    border-radius: var(--radius-pill); 
    border: none; 
    cursor: pointer; 
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    line-height: 15px;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-soft);
}
.btn-delete {
    display: inline-flex;
    height: 25px;
    align-items: center;
    justify-content: center;
    margin-top: 10px; 
    padding: 5px 15px; 
    background: var(--text-main); 
    color: #fff; 
    text-decoration: none; 
    border-radius: var(--radius-pill); 
    border: none; 
    cursor: pointer; 
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    line-height: 15px;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-soft);
    font-family: inherit;
}
.btn { 
    display: inline-block;
    align-items: center;
    justify-content: center;
    margin-top: 0px; 
    margin-bottom: 10px; 
    padding: 12px 24px; 
    background: var(--text-main); 
    color: #fff; 
    text-decoration: none; 
    border-radius: var(--radius-pill); 
    border: none; 
    cursor: pointer; 
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-soft);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

.btn-warning { 
    display: block;
    background: var(--accent-green); 
    color: var(--accent-green-text); 
    height: 25px;
    align-items: center;
    justify-content: center;
    margin-top: 10px; 
    padding: 5px 15px; 
    text-decoration: none; 
    border-radius: var(--radius-pill); 
    border: none; 
    cursor: pointer; 
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    line-height: 15px;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-soft);
    font-family: inherit;
}

.btn-warning:hover {
    background: var(--accent-green-hover);
}

form.inline { 
    display: inline-block; 
    margin: 0;
}

/* ================= FORMS ================= */
label { 
    display: block; 
    margin-top: 20px; 
    font-weight: 600; 
    font-size: 14px;
}

textarea, input, select { 
    width: 100%; 
    padding: 14px 20px; 
    margin-top: 8px; 
    box-sizing: border-box; 
    border: 2px solid transparent; 
    border-radius: var(--radius-card); 
    background: var(--surface);
    font-family: inherit;
    font-size: 14px;
    color: var(--text-main);
    box-shadow: var(--shadow-soft);
    transition: all 0.2s ease;
}

textarea:focus, 
input:focus, 
select:focus {
    outline: none;
    border-color: var(--accent-green); 
}

.error { 
    color: #991B1B; 
    font-size: 13px; 
    margin-top: 6px; 
    font-weight: 500;
}

/* ================= STATS CARDS ================= */
.stats-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
    gap: 20px; 
    margin-top: 30px; 
}

.stat-card { 
    background: var(--surface); 
    border: none; 
    border-radius: var(--radius-card); 
    padding: 30px 24px; 
    text-align: center; 
    box-shadow: var(--shadow-soft);
    transition: all 0.2s ease;
}

.stat-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-4px);
}

.stat-card .value { 
    font-size: 36px; 
    font-weight: 700; 
    color: var(--text-main); 
    letter-spacing: -1px;
}

.stat-card .label { 
    margin-top: 8px; 
    color: var(--text-muted); 
    font-size: 14px; 
    font-weight: 500;
}

/* ================= PAGINATION ================= */
.pagination { 
    margin-top: 30px; 
    display: flex; 
    gap: 8px; 
    align-items: center; 
    flex-wrap: wrap; 
    border-radius: 15px;
}

.pagination a, 
.pagination span { 
    padding: 10px 16px; 
    border-radius: var(--radius-pill); 
    font-size: 14px; 
    font-weight: 600;
    text-decoration: none; 
    color: var(--text-main); 
    background: var(--surface);
    box-shadow: var(--shadow-soft);
    transition: all 0.2s ease;
}

.pagination a:hover { 
    background: var(--bg-body);
}

.pagination .pagination-current { 
    font-weight: 700; 
    color: var(--accent-green-text); 
    background: var(--accent-green);
    box-shadow: none;
}

.pagination .pagination-disabled { 
    color: #C7C7CC; 
    background: transparent;
    box-shadow: none;
    cursor: not-allowed;
}

/* ================= FOOTER ================= */
footer { 
    text-align: center; 
    padding: 40px 20px; 
    color: var(--text-muted); 
    font-size: 14px; 
    font-weight: 500;
    border-top: none; /* Menghapus garis atas */
    margin-top: 40px; 
}
</style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Sistem Perpustakaan Digital Kampus
    </footer>
</body>
</html>