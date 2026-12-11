# LAPINE — Galeri Kelinci Retro

Galeri kelinci sederhana bergaya pixel dengan efek CRT. Dipakai sebagai repo contoh Modul 5 WAD (deploy Laravel ke Azure VM).

Fork dari [FrdMnhdl/FELINE](https://github.com/FrdMnhdl/FELINE). Pixel art kelinci (`public/images/pixel`) buatan sendiri. Efek CRT diadaptasi dari CodePen "But Wait!" karya Gymnase.

Foto kelinci (`database/seeders/images`) dari Wikimedia Commons, diperkecil ke lebar 800px:

| File | Pembuat | Lisensi |
| :--- | :--- | :--- |
| `arang.jpg` | SloMo2639 ([sumber](https://commons.wikimedia.org/wiki/File:Netherland_Dwarf_Bunny-Strider.JPG)) | Public Domain |
| `kopi.jpg` | Orlandkurtenbach ([sumber](https://commons.wikimedia.org/wiki/File:Holland_lop_bunny.JPG)) | Public Domain |
| `abu.jpg` | DestinationFearFan ([sumber](https://commons.wikimedia.org/wiki/File:Rex_rabbit_(lilac).jpg)) | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |
| `jahe.jpg` | HutchRock ([sumber](https://commons.wikimedia.org/wiki/File:Rabbit_-_Lionhead_breed.jpg)) | CC0 |
| `awan.jpg` | Sahrazad ([sumber](https://commons.wikimedia.org/wiki/File:Dutch_rabbit.jpg)) | Public Domain |
| `panda.jpg` | Avro52 ([sumber](https://commons.wikimedia.org/wiki/File:Angora_rabbit.jpg)) | Public Domain |

## Menjalankan di laptop

Butuh PHP 8.4 dan MySQL 8.

```bash
git clone https://github.com/ProsperousJoy/LAPINE.git
cd LAPINE
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Ubah bagian DB di `.env` ke MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka `http://localhost:8000`.

Seeder tidak memakai `factory()`/`fake()`, jadi juga jalan setelah `composer install --no-dev`.

## Akun login

| Akun | Email | Password |
| :--- | :--- | :--- |
| Kurator | `admin@lapine.test` | `password` |

Bisa diganti lewat `SEED_ADMIN_EMAIL` dan `SEED_ADMIN_PASSWORD` di `.env` sebelum `db:seed`.

## Halaman

| Alamat | Isi |
| :--- | :--- |
| `/login` | Login |
| `/bunnies` | Galeri kelinci (harus login) |
| `/bunnies/{id}` | Detail kelinci |
| `/api/bunnies` | JSON semua kelinci (publik) |
