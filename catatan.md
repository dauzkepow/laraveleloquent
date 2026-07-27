### Santri Koding - Laravel Relationship

https://github.com/dauzkepow/laraveleloquent.git
git@github.com:dauzkepow/laraveleloquent.git

#or create a new repository on the command line
echo "# laraveleloquent" >> README.md
git init
git add README.md
git commit -m "first commit"
git branch -M main
git remote add origin https://github.com/dauzkepow/laraveleloquent.git
git push -u origin main

#or push an existing repository from the command line
git remote add origin https://github.com/dauzkepow/laraveleloquent.git
git branch -M main
git push -u origin main

#Apa itu Eloquent
-> method yang didefinisikan di dalam Model dan digunakan untuk menghubungkan antar table yang saling berhubungan
memudahkan relasi antar table

- Contoh sederhana :
  1.sebuah nomor hanya boleh dimiliki oleh satu user (One to One)
  2.sebuah post bisa memiliki banyak komentar (One to Many)
  3.seorang user bisa memiliki banyak role dan sebuah role bisa memiliki banyak user (Many to Many)

proses seperti diatas sangat mudah karena cukup definisikan sebuah method relasi di dalam Model dan Laravel otomatis mengenalinya

#Buat Project Laravel
cara-1
composer global require laravel/installer
laravel new laraveleloquent
cara-2
composer create-project --prefer-dist laravel/laravel:^13.0 laraveleloquent

cd laraveleloquent
npm install && npm run build
code .

- buka terminal
  composer run dev
  php artisan serve

- buka browser = https://localhost:8000

- konfigurasi database
  file .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_eloquent_relationships
DB_USERNAME=root
DB_PASSWORD=

php artisan config:clear
php artisan migrate

- buat database di mysql = db_eloquent_relationships
