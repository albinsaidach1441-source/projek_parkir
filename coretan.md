=== PERINTAH DOCKER SEHARI-HARI ===

Mulai:    docker-compose up -d
Stop:     docker-compose down
Status:   docker ps
Log:      docker-compose logs -f
Restart:  docker-compose restart

Stop sementara:   docker-compose stop
Lanjutkan:        docker-compose start

# 1. Jalankan Docker (otomatis semua container)
docker-compose up -d

# 2. JALANKAN MIGRATION (cukup 1 KALI saja, setelah itu gak usah lagi)
docker exec ap_parkir-php php /var/www/html/artisan migrate --force

# 3. Jalankan Vue.js
cd web
npm run dev

# 1. Cek status
git status

# 2. Add semua file (kecuali yang kena .gitignore)
git add .

# 3. Commit
git commit -m "Initial commit: Parkir Pintar project"

# 4. Set remote (GANTI username-anda!)
git remote add origin https://github.com/username-anda/parkir-pintar.git

# 5. Cek remote
git remote -v

# 6. Push ke GitHub
git branch -M main
git push -u origin main

=======================================
# BAB XVII - Pengembangan Kelompok (Otentikasi)

Dokumen ini berisi panduan teknis dan pembagian tanggung jawab pengerjaan fitur otentikasi pada project.

---

## 📂 Struktur Folder & Penempatan File

### Backend (Laravel) - `backend/`
```text
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Auth/
│   │   │       ├── LoginController.php      ← (a, b, c)
│   │   │       ├── RegisterController.php   ← (a)
│   │   │       ├── TwoFactorController.php  ← (a - OTP/TOTP)
│   │   │       └── LogoutController.php     ← (c)
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php             ← (e - Private pages)
│   │   │   └── RoleMiddleware.php           ← (e - Admin/Satpam/Mhs)
│   │   └── Kernel.php                       ← (c, e)
│   └── Models/
│       └── User.php                         ← (a - Role, 2FA secret)
├── config/
│   ├── app.php                              ← (b - HTTPS)
│   ├── session.php                          ← (c, d - HttpOnly cookie)
│   ├── sanctum.php                          ← (c - API token)
│   └── auth.php                             ← (c)
├── routes/
│   ├── web.php                              ← (e - Halaman publik/private)
│   └── api.php                              ← (e - API mobile)
└── database/
    └── migrations/                          ← (a - Tabel users & role)
```

### Frontend (Vue.js) - `web/src/`
```text
web/src/
├── router/
│   └── index.js                             ← (e - Navigation guard)
├── views/
│   ├── LandingPage.vue                      ← (e - Publik)
│   ├── Login.vue                            ← (a, b, c)
│   ├── Register.vue                         ← (a)
│   ├── VerifyOTP.vue                        ← (a - 2FA)
│   └── Dashboard.vue                        ← (e - Private)
├── components/
│   └── Navbar.vue                           ← (e)
├── stores/
│   └── auth.js                              ← (c - Token/session)
└── plugins/
    └── axios.js                             ← (b, c, d - withCredentials)
```

---

## 📊 Matriks Pembagian Pengerjaan


| Sub Bab | Backend (Laravel) | Frontend (Vue.js) |
| :--- | :--- | :--- |
| **a. Faktor Identitas** | `User.php`, `TwoFactorController.php`, `Migrations` | `Login.vue`, `Register.vue`, `VerifyOTP.vue` |
| **b. Transmisi Data** | `config/app.php`, `AppServiceProvider.php`, `Hash::make()` | `axios.js` (Base URL HTTPS) |
| **c. Mekanisme Sesi** | `session.php`, `sanctum.php`, `Kernel.php`, `LogoutController.php` | `auth.js` (Pinia/Vuex), `localStorage/Cookie` |
| **d. Keamanan Client** | `session.php` (HttpOnly & Secure Flag) | `axios.js` (`withCredentials: true`) |
| **e. Publik & Private** | `web.php`, `Authenticate.php`, `RoleMiddleware.php` | `router/index.js` (Guard), `Navbar.vue`, `Dashboard.vue` |

---

## 📝 Ringkasan Teknis

1.  **Otentikasi Multifaktor (a):** Implementasi pengiriman kode OTP atau penggunaan TOTP yang disimpan di tabel `users`.
2.  **Keamanan Transmisi (b):** Penggunaan Bcrypt (default Laravel) untuk password dan pemaksaan protokol HTTPS pada config.
3.  **Manajemen Sesi (c & d):** Menggunakan Laravel Sanctum. Backend mengatur cookie sebagai `HttpOnly` agar tidak bisa diakses oleh XSS.
4.  **Kontrol Akses (e):** Pengecekan middleware di backend dan *Navigation Guard* di frontend berdasarkan status login atau role user.

---

## 👥 Alur Kerja Tim (Git)

1. **Buat Branch:** `git checkout -b feature/auth-bersama`
2. **Commit Kerja:** `git commit -m "feat(auth): deskripsi pengerjaan"`
3. **Push & PR:** `git push origin feature/auth-bersama` lalu buat Pull Request ke branch `develop`.
=======================================
 git init
git add README.md
git commit -m "first commit"
git branch -M main
git remote add origin git@github.com:albinsaidach1441-source/projek_parkir.git
git push -u origin main