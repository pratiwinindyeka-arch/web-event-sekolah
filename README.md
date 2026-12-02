# Event Laravel — Setup

## 1. Buat project & install library QR
    composer create-project laravel/laravel event-app
    cd event-app
    composer require endroid/qr-code:^6.0      # butuh PHP 8.2+ dan ekstensi GD

## 2. Salin isi folder kit ini ke project (timpa file yang sama)
    app/  bootstrap/app.php  database/  public/  resources/views/  routes/web.php
(Migration bawaan Laravel dibiarkan; migration `add_role` hanya menambah kolom `role` di tabel users.)

## 3. Atur .env
    DB_CONNECTION=sqlite            # atau mysql
    MAIL_MAILER=log                 # testing: email masuk storage/logs/laravel.log
    # Produksi (Gmail/Mailtrap/SMTP lain):
    # MAIL_MAILER=smtp  MAIL_HOST=...  MAIL_PORT=587  MAIL_USERNAME=...  MAIL_PASSWORD=...
    # MAIL_FROM_ADDRESS="event@domain.com"

## 4. Jalankan
    php artisan migrate --seed
    php artisan storage:link          # wajib agar gambar event tampil
    php artisan serve

Sudah punya database lama? Cukup: php artisan migrate  &&  php artisan storage:link

## Akun demo (password: password)
- admin@example.com
- petugas@example.com
- user@example.com
