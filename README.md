# GD6_2992

## Catatan artisan serve dan composer run dev

Modul ini cukup memakai php artisan serve karena project ini berjalan di server lokal.

## Cara Menjalankan Proyek TiketWar
1. Nyalakan Apache dan MySQL di XAMPP, lalu buat database `tiketwar` di phpMyAdmin.
2. Dari folder repository, masuk ke folder proyek: `cd tiketwar`
3. `composer install`
4. Salin `.env.example` menjadi `.env` (macOS/Linux: `cp .env.example .env`, Windows:
`copy .env.example .env`).
5. Ubah bagian DB_ di `.env` sesuai bab 4, lalu `php artisan key:generate`
6. `php artisan migrate:fresh --seed`
7. `php artisan serve`

## Jawaban Latihan Debugging

1. Koneksi ditolak:
   Error terjadi karena MySQL belum aktif atau konfigurasi koneksi tidak sesuai. Jadi, periksa status MySQL di XAMPP, lalu pastikan host dan port pada .env sudah benar.
2. Model belum punya $fillable:
   Error terjadi karena atribut belum didaftarkan dalam $fillable. Solusinya adalah menambahkan atribut yang diperlukan. Jika kolom tanggal tidak didaftarkan, nilainya dapat diabaikan saat penyimpanan sehingga data menjadi tidak lengkap atau muncul error.
3. 419 Page Expired:
   Error terjadi karena form tidak menyertakan token CSRF. Solusinya adalah menambahkan @csrf pada form.
4. 405 Method Not Allowed:
   Error terjadi karena form mengirim POST, sedangkan route membutuhkan PUT. Solusinya adalah menambahkan @method('PUT') pada form edit.

## Jawaban Pertanyaan Seeder

Jumlah data tetap 3 promotor dan 5 konser karena migrate:fresh menghapus tabel beserta data sebelumnya, lalu membuatnya kembali. Setelah itu, --seed mengisi ulang data yang sama, sehingga jumlahnya tidak bertambah.


## JAWABAN UNGUIDED 8

1. Soal 1: 
   Filter ini aman karena Laravel Query Builder menggunakan mekanisme parameter binding. Nilai kota yang dimasukkan pengguna dipisahkan dari perintah SQL dan diperlakukan sebagai data, bukan sebagai bagian dari perintah SQL. Dengan demikian, input pengguna tidak dapat mengubah struktur query yang dijalankan.
   
2. Soal 2:
   Status 401 Unauthorized terjadi ketika pengguna tidak berhasil diautentikasi, misalnya karena tidak menyertakan token atau menggunakan token yang tidak valid. Sementara itu, status 403 Forbidden terjadi ketika token yang digunakan valid, tetapi tidak memiliki hak akses yang dibutuhkan.

   Pada pengujian ini, request tanpa token menghasilkan 401, sedangkan token dengan ability konser:baca menghasilkan 403 karena tidak memiliki ability pesanan:baca. Token dengan ability pesanan:baca dapat mengakses endpoint dan menghasilkan status 200 OK.
   
3. Soal 3:
   Token yang tidak memiliki waktu kedaluwarsa dapat terus digunakan oleh pihak lain apabila terjadi kebocoran, selama token tersebut belum dicabut dan masih valid. Hal ini memungkinkan pihak yang tidak berwenang mengakses API tanpa mengetahui email dan password pengguna. Dengan memberikan waktu kedaluwarsa, risiko penyalahgunaan dapat dikurangi karena token hanya berlaku dalam jangka waktu tertentu.

4. Soal 4:
   Perintah "php artisan migrate:fresh --seed" akan menghapus seluruh tabel, membuat ulang struktur database, dan menjalankan seeder. Karena AdminSeeder mengambil kata sandi dari variabel ADMIN_PASSWORD pada file .env, akun admin akan kembali menggunakan kata sandi yang tersimpan pada file tersebut. Akibatnya, kata sandi baru yang sebelumnya diubah melalui aplikasi akan hilang dan admin harus menggunakan kata sandi dari .env untuk login kembali.

5. Soal 5:
   Status 204 No Content digunakan karena proses penghapusan berhasil dilakukan tanpa perlu mengembalikan response body. Server cukup memberikan informasi melalui status HTTP bahwa data berhasil dihapus.

   Konser yang sudah memiliki pesanan tidak boleh dihapus karena data pesanan memiliki hubungan dengan data konser. Penghapusan dapat menyebabkan hilangnya referensi pesanan atau riwayat transaksi serta mengganggu integritas data. Oleh karena itu, penghapusan ditolak dengan status 409 Conflict.

6. Soal 6:
   Pemeriksaan status dilakukan setelah lockForUpdate() agar sistem membaca status terbaru dan mencegah transaksi lain mengubah data pesanan secara bersamaan. Jika pemeriksaan dilakukan sebelum penguncian, beberapa request dapat membaca status yang sama dan lolos validasi secara bersamaan. Hal tersebut dapat menyebabkan race condition, seperti pembatalan ganda dan pengembalian stok lebih dari satu kali. Dengan penguncian baris di dalam transaksi, perubahan data dapat dilakukan secara konsisten.

7. Soal 7:
   Menghitung langsung di database lebih efisien karena aplikasi tidak perlu mengambil dan menyimpan seluruh data pesanan ke dalam memori PHP. Database hanya mengembalikan hasil agregasi yang dibutuhkan sehingga dapat mengurangi penggunaan memori, transfer data, dan beban pemrosesan aplikasi. Pendekatan ini juga lebih sesuai ketika jumlah data pesanan semakin besar.
