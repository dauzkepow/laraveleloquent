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

# One to One

- jika data tabel A hanya boleh dimiliki satu data di dalam tabel B (A has one B), dan data tabel B hanya boleh dimiliki oleh data tabel A (B Belongs to A)

- cukup berikan foreign key di table B berupa id yang ada di table A
  Tabel_A
  users
  id int primary keys
  name string
  email string
  password string

Tabel_B
phones
id int
user_id int {foreign key}
phone int

table users
id name
1 Fika Ridaul Maulayya
2 Rizqi Maulana
3 Yudi Purwanto

table phones
id phone user_id
1 0857852224 2
2 081200046719 1
3 089223918038 3

- field user_id di dalam table phone akan menyimpan nilai id dari table users, dengan begitu relasi one-to-one bisa terpenuhi

- Buat Model dan Migration Phone
  model dan table users tidak perlu buat lagi karena sudah ada bawaan laravel

php artisan make:model Phone -m

- edit file migration phone

- buat migration
  php artisan migrate

- Buat Relasi One to One Model User dan Phone
  buka app/Models/User.php
  edit kode

- Buat kebalikannya atau inverse / Belongs To agar bisa panggil data user melalui data phone
  buka app/Models/Phone.php
  ubah kodenya

- Buat Controller User
  untuk ambil data user melalui Model dan kita parsing atau kirim ke dalam view

    php artisan make:controller UserController

    lalu edit

- Tambah Route
  routes/web.php

- tampilkan data di view
  users.blade.php di dalam resource/views

- Uji Coba Pastikan Berhasil!!!

# One To Many

-> relasi satu data table A boleh memiliki banyak data di table B
-> satu data post bisa memiliki banyak komentar
-> foreign key pada table B tidak bersifat unique sehingga dapat meyimpan data yang sama, kalau one to one foreign key unique (tidak ada data yang sama)

table posts
id | title
1 |Judul Post 1
2 | Judul Post 2

table comments
id | comment | post_id
1 | Mantab | 2
2 | Sukses selalu | 2
3 | terima kasih | 1
4 | Sukses tanpa error | 2
5 | Mantab bener tutornya | 1

- field foreign key post_id dalam table comments dapat menyimpan id yang sama dari table posts
  , dengan begini relasi one-to-many dapat terpenuhi

- Buat Model dan Migration Post
  php artisan make:model Post -m

edit file migration posts pada function up()

- buat Model dan Migration Comment
  php artisan make:model Comment -m

edit file migration comment pada function up()

- jalankan migration
  php artisan migrate

- Buat relasi One to Many table posts dan table comments
- Relasi many dari Model Post ke Model Comment
  app/Models/Post.php

- Relasi BelongsTo dari Model Comment ke Model Post
  app/Models/Comment.php

- Buat Controller Post
  php artisan make:controller PostController
  lalu edit file PostController.php

- Buat route
  routes/web.php

- Tampilkan Data di View
  resources/views/posts.blade.php

- Uji Coba

# Many To Many

- relasi table A bisa memiliki banyak data di dalam table B dan juga sebaliknya
- harus memiliki satu table lagi = pivot table

Struktur:
table user
id name
1 Daus
2 Retno
3 Bisma

table role
1 super admin
2 admin
3 user

tabel user_role (pivot table)
user_id role_id
1 1
1 2
2 2
3 1
3 3

- Buat Model dan Migration Role
  Model dan Migration User sudah ada tinggal buat untuk Role
  php artisan make:model Role -m

- edit role migration pada function up()

- Buat Migration User Role tanpa Model
  untuk pivot table akan berisi relasi ke dalam 2 table
  php artisan make:migration create_user_role_table

- edit user_role_table migration pada function up()

- jalankan Migration
  php artisan migrate

- Buat Relasi Many To Many User
  app\Models\User.php

- Buat Relasi Many To Many Role
  app\Models\Role.php

- Tampilkan Data Role di Data User
  pastikan data sudah dimasukkan ke masing masing table

resources/views/users.blade.php

- Uji Coba pastikan kolom Roles dan isinya ada!
