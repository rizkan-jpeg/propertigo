# PropertiGo

**Listing properti & jadwal survei**: calon pembeli bisa mencari rumah, apartemen, ruko, dan tanah, menyimpan favorit, menghitung simulasi KPR, lalu memilih jam survei. Admin agen mengelola listing dan mengonfirmasi jadwal survei.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Semua listing, harga, dan agen adalah **data contoh fiktif**, bukan penawaran nyata.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Publik** | Pencarian dengan filter tujuan (jual/sewa), tipe, kota, rentang harga, kamar tidur, dan urutan. Listing draf tidak pernah tampil |
| | Halaman detail: galeri, spesifikasi, harga per m², penghitung kunjungan, dan listing serupa |
| | Simulasi KPR (anuitas bunga tetap) di landing page dan di setiap listing jual |
| **User (calon pembeli)** | Simpan / hapus favorit |
| | Ajukan survei: besok sampai 3 minggu ke depan, Senin–Sabtu, 5 slot per hari. Slot yang sudah dipesan orang lain ditolak, dan satu pembeli hanya boleh punya satu survei aktif per listing |
| | Dashboard: survei mendatang, favorit, listing baru. Batalkan survei sendiri |
| **Admin** | CRUD listing (foto berupa ID Unsplash yang divalidasi, status tersedia / negosiasi / terjual / draf, unggulan) |
| | Jadwal survei: filter status, konfirmasi / selesai / batal, catatan agen untuk pembeli |
| | Dashboard: listing aktif, permintaan menunggu, agenda 7 hari, listing paling diminati, sebaran per kota |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, validasi semua input, dan pembeli hanya bisa membatalkan survei miliknya sendiri.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/propertigo.git && cd propertigo
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (agen) | `admin@demo.test` | `password` |
| User (calon pembeli) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes PropertiGo: filter publik, draf tersembunyi, role, favorit, validasi & bentrok jadwal survei, kepemilikan, CRUD listing, status survei
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus PropertiGo:
- `app/Models/{Listing,Viewing}.php`
- `app/Http/Controllers/{ListingController,BuyerController,Admin/*}.php`
- `routes/project.php`
- `resources/views`
- `resources/css/theme.css`
- Simulasi KPR di `resources/js/app.js`

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): John Fornander, Stephan Bechert, Yaroslav Alekseenko, Frames For Your Heart, Zac Gudakov, Pixasquare, Salman Saqib, Michael Brown, deborah cortelazzi, Patrick Perkins, Francesca Tosolini, Jarek Ceborski, Naomi Hebert, Minh Pham. Font: Plus Jakarta Sans (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
