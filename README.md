## Langkah-langkah instalasi proyek

1. clone proyek : `git clone https://github.com/abdurrohman14/tokobuku.git`
2. buka proyek dalam code editor lalu jalankan : 
   - `composer install`
   - `npm install`
   - `npm run build`
3. salin file .env.example kemudian rename menjadi .env
4. setup database pada file .env :
   `DB_CONNECTION=mysql`
   `DB_HOST=127.0.0.1`
   `DB_PORT=3306`
   `DB_DATABASE=TokoBuku`
   `DB_USERNAME=root`
   `DB_PASSWORD=`
5. lalu jalankan perintah : `php artisan migrate --seed`, kemudian jalankan perintah 
   `php artisan key:generate`
6. Untuk menjalankan ketik perintah `php artisan serve` pada terminal

## Persyaratan

- `PHP Versi 8.2`
- `Framework Laravel Versi 12`
- `XAMPP/Laragon`
