# CalmSphere - Mental Wellness Platform

## 📖 Penjelasan Aplikasi

CalmSphere adalah aplikasi web berbasis Laravel untuk mendukung kesehatan mental dan kesejahteraan psikologis pengguna. Aplikasi ini menyediakan fitur mood tracker untuk memantau kondisi emosional harian, sistem booking terapi online dengan terapis profesional berlisensi, modul pembelajaran interaktif tentang manajemen stres dan kecemasan, serta komunitas anonim untuk berbagi pengalaman dan dukungan sesama pengguna. Dilengkapi dengan dashboard admin untuk monitoring dan laporan lengkap dengan filter.

## 👥 Role User

Aplikasi ini memiliki **2 Role User**:

### 1. Admin
- **Email**: `admin@calmsphere.com`
- **Password**: `admin123`
- **Akses**: 
  - Semua fitur user
  - Admin Dashboard dengan statistik sistem
  - Laporan Mood dengan filter (tanggal, score, user)
  - Laporan Appointment dengan filter (tanggal, status, therapist)

### 2. User (Regular)
- **Cara Akses**: Register akun baru di halaman `/register`
- **Akses**:
  - Dashboard personal
  - Mood Tracker
  - Therapy Booking
  - Community Forum
  - Interactive Modules

## ✅ Pemenuhan Kriteria Proyek (80/80 Poin)

### Minimal Requirement ✅
| Kriteria | Status | Keterangan |
|----------|--------|------------|
| User role minimal 2 | ✅ | Admin & User |
| Database minimal 8 tabel | ✅ | 10 tabel (users, therapists, modules, appointments, moods, community_posts, user_modules, sessions, cache, jobs) |
| Master | ✅ | therapists, modules |
| Transaksi | ✅ | appointments, moods, community_posts |
| Laporan (minimal 1 + filter) | ✅ | 2 laporan: Mood Report & Appointment Report dengan multiple filters |
| Laravel dan PHP | ✅ | Laravel 12.x, PHP 8.2+ |

### Poin Kriteria

#### [10 Poin] Tampilan - Layouting + Tampilan Rapi ✅
- Menggunakan Blade Layouts (`app-layout`, `guest-layout`)
- Responsive design dengan Tailwind CSS
- Consistent UI/UX di semua halaman
- Modern dan user-friendly interface

#### [5 Poin] Validasi ✅
- Form validation di semua input (register, login, mood tracker, therapy booking, community post)
- Server-side validation dengan Laravel Request
- Error messages yang jelas
- Contoh: `$request->validate(['content' => 'required|string|max:500'])`

#### [15 Poin] Model + Relationship ✅
**7 Models dengan Relationships Lengkap:**
- `User` → hasMany(Mood, Appointment, CommunityPost)
- `Therapist` → hasMany(Appointment)
- `Appointment` → belongsTo(User, Therapist)
- `Mood` → belongsTo(User)
- `CommunityPost` → belongsTo(User)
- `Module` → hasMany(UserModule)
- `UserModule` → belongsTo(User, Module)

#### [10 Poin] Cookie/Session/Session Flash ✅
- Session-based authentication
- Flash messages untuk feedback (`with('success', 'Post created!')`)
- Remember me functionality
- Session management (`$request->session()->invalidate()`)

#### [15 Poin] AUTH ✅
- **Laravel Breeze** (Full 15 poin, bukan manual)
- Email verification
- Password reset
- Protected routes dengan middleware
- Secure authentication system

#### [10 Poin] Middleware ✅
**6 Middleware Digunakan:**
- `auth` - Proteksi route yang butuh login
- `verified` - Email verification required
- `guest` - Hanya untuk yang belum login
- `admin` - Custom middleware untuk admin only
- `signed` - Signed URL verification
- `throttle` - Rate limiting

#### [15 Poin] Ajax ✅
**Like Post Feature dengan AJAX:**
- URL: `POST /community/posts/{post}/like`
- Menggunakan Axios untuk HTTP request
- Optimistic UI update (langsung update tanpa tunggu response)
- Error handling
- Tanpa reload halaman
- Real-time interaction

**Implementasi:**
```javascript
fetch(`/community/posts/${postId}/like`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ action: 'like' })
})
```

## 🎯 Fitur Aplikasi

### Fitur User
1. **Authentication System**
   - Register, Login, Logout
   - Email verification
   - Password reset
   - Session management

2. **Mood Tracker**
   - Catat mood harian (skala 1-5)
   - Tambah deskripsi mood
   - Lihat riwayat mood
   - Streak counter

3. **Therapy Booking**
   - Browse 4 terapis berlisensi
   - Lihat profil lengkap (spesialisasi, rating, harga)
   - Book therapy session
   - Lihat upcoming appointments

4. **Interactive Modules**
   - 12 modul pembelajaran
   - Kategori: Anxiety, Stress Relief, Mindfulness, Sleep
   - Progress tracking
   - Mark as completed

5. **Community Forum**
   - Post anonim untuk privasi
   - 4 kategori post
   - Like post dengan AJAX
   - Real-time interaction

6. **Personal Dashboard**
   - Current streak
   - Mood entries count
   - Modules completed
   - Upcoming sessions
   - Recent moods

### Fitur Admin
1. **Admin Dashboard**
   - Total users, moods, appointments, posts
   - Recent users list
   - Recent mood entries
   - Quick access to reports

2. **Mood Report** (Laporan + Filter)
   - Filter by date range (start_date, end_date)
   - Filter by mood score (1-5)
   - Filter by user
   - Statistics: Total, Average, Today, This Week
   - Pagination
   - Export-ready data

3. **Appointment Report** (Laporan + Filter)
   - Filter by date range (start_date, end_date)
   - Filter by status (scheduled/completed/cancelled)
   - Filter by therapist
   - Statistics: Total, Scheduled, Completed, Cancelled
   - Pagination

## 🗄️ Database Structure (10 Tabel)

### Master Tables
1. **therapists** - Data terapis (name, specialties, rating, price)
2. **modules** - Modul pembelajaran (title, category, duration)

### Transaksi Tables
3. **appointments** - Booking terapi (user_id, therapist_id, status)
4. **moods** - Mood tracking (user_id, mood_score, description)
5. **community_posts** - Forum posts (user_id, content, likes)

### Supporting Tables
6. **users** - User accounts (name, email, role)
7. **user_modules** - Progress modul (user_id, module_id, status)
8. **sessions** - Session management
9. **cache** - Application cache
10. **jobs** - Queue jobs

## 🔗 Link Repository

**GitHub**: https://github.com/SouXBT/CalmSphere.git

## 🚀 Cara Instalasi

1. **Clone Repository**
```bash
git clone https://github.com/SouXBT/CalmSphere.git
cd CalmSphere
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Setup Database**
```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class=TherapistSeeder
php artisan db:seed --class=ModuleSeeder
php artisan db:seed --class=AdminSeeder
```

5. **Build Assets**
```bash
npm run build
```

6. **Run Application**
```bash
php artisan serve
```

Akses: `http://127.0.0.1:8000`

## 👨‍💻 Kontribusi Pengembangan

### MARCO SUTEDJO - 224117136
**PROYEK SOLO - Mengembangkan Seluruh Aplikasi:**

#### Authentication & User Management
- Authentication System dengan Laravel Breeze (Register, Login, Logout)
- Email verification & Password reset
- Role System (Admin & User)
- Admin Middleware untuk proteksi route
- Session management

#### Core Features
- **Mood Tracker**: CRUD mood entries dengan skala 1-5, deskripsi, dan streak counter
- **Therapy Booking System**: Browse terapis, booking appointment, view upcoming sessions
- **Community Forum**: Post anonim, kategori post, AJAX like feature
- **Interactive Modules**: 12 modul pembelajaran dengan progress tracking

#### Admin Features
- Admin Dashboard dengan statistik lengkap (users, moods, appointments, posts)
- Mood Report dengan filter (date range, mood score, user) + pagination
- Appointment Report dengan filter (date range, status, therapist) + pagination
- Recent users & mood entries monitoring

#### Technical Implementation
- Database design & migrations (10 tabel)
- Model relationships (7 models dengan hasMany/belongsTo)
- Seeders untuk data dummy (Therapist, Module, Admin)
- Form validation di semua input
- AJAX implementation untuk like post
- Responsive UI dengan Tailwind CSS
- Blade layouts & components

#### Additional
- README.md documentation
- Git repository management
- Testing & debugging seluruh fitur

## 🛠️ Teknologi

- **Backend**: Laravel 12.x, PHP 8.2+
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Database**: SQLite
- **Authentication**: Laravel Breeze
- **AJAX**: Axios
- **Build Tool**: Vite

## 📊 Total Poin: 80/80 ✅

Semua kriteria proyek terpenuhi dengan implementasi lengkap dan fungsional.

---

**CalmSphere** - Your Mental Wellness Companion 🌟
