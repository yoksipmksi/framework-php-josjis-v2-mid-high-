# framework-josjis — v2

v2 adalah evolusi dari v1 (bukan rewrite dari nol). Struktur folder utama
(`pages/`, `core/`, `components/`) tetap sama — supaya migrasi project dari
v1 ke v2 tidak perlu rombak total. Yang ditambahkan di v2 murni lapisan
reusable + hal-hal yang wajib ada sebelum project dipakai lebih serius
(deploy, error handling).

**Prinsip yang tetap dipertahankan:** PHP native, page-based, tanpa ORM,
tanpa framework besar, tanpa Node.js (Tailwind pakai CLI standalone).

---

## 1. Reusable CRUD — `core/Model.php`

Base class buat query dasar (`all`, `find`, `create`, `update`, `delete`,
`paginate`) supaya tidak ditulis ulang tiap resource. **Bukan ORM** — tidak
ada relasi/eager-loading. Kalau butuh query spesifik, tetap boleh (dan
sebaiknya) tambah method sendiri di model turunannya yang manggil
`DB::query()` langsung.

```php
// core/models/User.php
class User extends Model
{
    protected static $table = 'users';

    // Method spesifik, di luar yang disediakan base Model
    public static function findByEmail($email) {
        return DB::first("SELECT * FROM users WHERE email = ?", [$email]);
    }
}

// pemakaian:
User::all();
User::find(5);
User::create(['name' => 'Budi', 'email' => 'budi@x.com', ...]);
User::update(5, ['name' => 'Budi Baru']);
User::delete(5);
User::paginate($page, 10);   // -> ['items'=>.., 'total'=>.., 'current_page'=>.., 'last_page'=>..]
```

Seluruh CRUD user di `pages/admin/` sudah direfactor pakai ini (bandingkan
dengan v1 yang masih nulis SQL manual di tiap `_act.php`).

## 2. Validasi & Sanitasi — `core/Validator.php`

**Strategi sanitasi (penting dipahami):**
- Input string di-`trim()` otomatis. Itu saja.
- **Tidak** strip tag HTML dari input — karena bisa merusak data sah (nama
  "D'Angelo", "R&D Manager", dst).
- XSS dicegah saat **output**, lewat `e()` (wrapper `htmlspecialchars()`) —
  bukan saat input.
- SQL Injection dicegah lewat prepared statement (`DB` class), bukan lewat
  sanitasi string manapun.
- **Validasi frontend (JS/HTML5) itu cuma buat kenyamanan user**, bukan
  keamanan — bisa di-bypass total lewat curl/Postman. Validator server-side
  ini yang sungguhan dipercaya.

```php
$validator = Validator::make($_POST)
    ->required('name', 'Nama')
    ->required('email', 'Email')
    ->email('email')
    ->unique('email', 'users')        // cek ke DB, exclude id tertentu saat edit: ->unique('email','users',$id)
    ->required('password', 'Password')
    ->min('password', 6, 'Password')
    ->in('role', ['admin', 'user'], 'Role');

if ($validator->fails()) {
    $error = $validator->firstError();      // pesan pertama (buat banner umum)
    $validator->error('email');             // pesan spesifik field 'email' (buat inline di form)
} else {
    $data = $validator->validated();        // data yang sudah di-trim, siap insert/update
}
```

View sekarang bisa tampilkan error di sebelah masing-masing input (lihat
`pages/admin/reg_view.php` sebagai contoh), bukan cuma satu banner umum di
atas seperti v1.

## 3. Error Handling & Logging — `core/bootstrap.php`

Mode diatur lewat `.env`:
```
APP_DEBUG=true    # development: error tampil detail (SQL, path file, stack trace)
APP_DEBUG=false   # production: user cuma lihat "500 - Terjadi Kesalahan",
                  # detail tetap tercatat ke storage/logs/error.log
```

**PENTING: pastikan `APP_DEBUG=false` sebelum deploy ke production.** Kalau
lupa, detail internal (termasuk query SQL) bisa bocor ke pengunjung saat
ada error.

Semua exception yang tidak ditangkap manual (termasuk `PDOException` dari
koneksi/query database yang gagal) otomatis tertangkap, dicatat ke log,
dan direspons sesuai mode di atas — jadi `pages/*.php` tidak perlu
try/catch di mana-mana untuk kasus umum.

Log ada di `storage/logs/error.log` (folder ini diabaikan git kecuali
`.gitkeep`, supaya log tidak numpuk di repo).

## 4. Security Headers

Dipasang otomatis di `core/bootstrap.php` untuk setiap response:
- `X-Frame-Options: SAMEORIGIN` — cegah clickjacking (halaman ditaruh di iframe situs lain)
- `X-Content-Type-Options: nosniff` — cegah browser menebak tipe file
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Content-Security-Policy` (hanya saat `APP_DEBUG=false`) — kalau nanti
  nambah CDN eksternal, tambahkan domainnya di header CSP ini.

## 5. Developer Experience — Scaffold Generator

`tools/make-resource.php` — generate CRUD admin baru dari template, supaya
tidak copy-paste manual tiap resource baru.

```bash
php tools/make-resource.php products
```

Menghasilkan:
```
core/models/Product.php
pages/admin/products/
  index.php, reg.php, reg_act.php, reg_view.php,
  edit.php, edit_act.php, edit_view.php, delete.php
```

Sudah pakai pola `Model` + `Validator` dari awal. **Yang WAJIB disesuaikan
manual setelah generate:**
1. Buat tabelnya sendiri di database (lihat `database.sql` sebagai contoh)
2. Sesuaikan kolom form & aturan validasi (default cuma field `name`)
3. Tambah link menu ke resource baru itu kalau perlu

Sudah dites: `php tools/make-resource.php products` lalu langsung submit
data via form — tersimpan benar ke database tanpa edit manual apa pun
(selain bikin tabelnya).

## 6. Test Ringan — `tests/run.php`

Tanpa PHPUnit/dependency apa pun. Cukup buat jaga fungsi kritis (Validator,
CSRF, escaping) tidak diam-diam rusak pas ada perubahan.

```bash
php tests/run.php
```

13 assertion, mencakup: Validator (required/email/min/in/trim), CSRF
(token generation & verifikasi), dan `e()` (escaping).

## 7. Deploy Readiness

**Apache** — `public/.htaccess` sudah disiapkan (rewrite semua request
non-file ke `index.php`, blok akses langsung ke `.env`).

**Nginx** — `nginx.conf.example` sebagai starting point, sesuaikan
`server_name`, `root`, dan path socket php-fpm.

Kedua konfigurasi ini penting karena `php -S` (built-in dev server) otomatis
melempar semua request ke `index.php`, tapi Apache/Nginx **tidak** — tanpa
konfigurasi ini, semua URL selain `/` akan 404 di production.

## 8. Pagination

`Model::paginate($page, $perPage)` sudah dipakai di dashboard admin
(`pages/admin/index.php`). Otomatis sembunyikan navigasi halaman kalau
datanya sedikit (≤ 1 halaman).

---

## Setup

```bash
# 1. Database
mysql -u root -p < database.sql

# 2. Environment
cp .env.example .env
# edit .env: DB_PASS sesuai punya kamu, APP_DEBUG=true untuk development

# 3. Tailwind (tanpa Node.js — lihat instruksi di v1 soal binary standalone)
curl -sL https://github.com/tailwindlabs/tailwindcss/releases/latest/download/tailwindcss-linux-x64 -o tailwindcss
chmod +x tailwindcss

# 4. Jalankan
./dev.sh

# 5. (Opsional) Jalankan test
php tests/run.php
```

Login awal: `admin@example.com` / `admin123` — segera ganti lewat menu
Edit di `/admin` setelah login pertama.

## Yang SENGAJA belum ditambahkan (biar tetap ringan di awal)

- Migrations (versi skema DB) — `database.sql` manual masih cukup untuk 1
  developer/1 server. Baru worth ditambah kalau ada banyak environment.
- Query builder chainable penuh (`->where()->orderBy()` dst) — kalau nanti
  butuh filter dinamis kompleks, ini kandidat kuat buat v3.
- Job queue / scheduled tasks — baru relevan kalau ada tugas berat yang
  tidak boleh bikin user nunggu di request HTTP.
- Template engine (`layout()`/`section()`) — native PHP templating masih
  dipertahankan, cukup untuk UI yang belum terlalu kompleks.
