# Panduan Pengujian Black-Box dan Performa VEKTORIS

Dec 13, 2026 · @alevlrt

## Cara memakai panduan ini

Panduan ini menuntun Anda menjalankan 16 skenario black-box (UI-01 sampai UI-16) dan 5 skenario performa (P-01 sampai P-05) pada laporan **LAPORAN\_CAPSTONE\_FIX**, lalu memindahkan hasilnya ke Tabel 4.8 dan bagian lain yang ikut berubah. ID, masukan, dan hasil yang diharapkan di setiap skenario sama dengan Tabel 3.7 dan Tabel 3.8. Panduan ini tidak berisi hasil pengujian; hasilnya harus berasal dari pengamatan Anda sendiri.

**Urutan kerja yang disarankan**

1. Bagian A: jalankan aplikasi, siapkan dua akun, dan buat folder bukti.
2. UI-02 lebih dulu, karena menghasilkan akun pengguna (visitor) yang dipakai UI-12 dan UI-13.
3. UI-01, UI-03 sampai UI-10, UI-12 sampai UI-14, lalu UI-15 dan UI-16 sebagai pemeriksaan tambahan.
4. Bagian C (performa) sebelum UI-11.
5. UI-11 paling akhir, karena skenario ini mematikan layanan model. Hidupkan kembali layanan itu setelah selesai.

**Aturan pencatatan**

- Tulis apa yang terlihat, bukan apa yang diharapkan. Hasil Tidak sesuai yang dicatat jujur lebih aman di depan dosen pembimbing daripada hasil Sesuai yang tidak bisa dibuktikan.
- Satu skenario, satu catatan: tanggal dan jam, peramban beserta versinya, akun, emiten, hasil aktual, status, dan nama berkas bukti.
- Setiap skenario punya bukti: tangkapan layar untuk keadaan statis, rekaman layar untuk yang berurutan atau bergerak.
- Bila menemukan kerusakan, catat hasil awalnya apa adanya. Jika Anda memperbaikinya, uji ulang dan catat hasil ulang sebagai catatan terpisah.

**Gaya penulisan Hasil Pengujian (mengikuti Tabel 4.8)**

- Kalimat deskriptif dalam bahasa Indonesia baku, satu sampai tiga kalimat, tanpa kata ganti orang pertama.
- Sebut yang tampak atau terukur beserta nilainya, misalnya emiten, lookback, tanggal, atau angka pada layar. Contoh pada Tabel 4.8: Pada 20 Januari 2026, tooltip memuat Harga aktual Rp 7.611, Prediksi LSTM Rp 7.726, Selisih Rp 116, dan Akurasi 98,48%.
- Rujuk bukti dengan nomor gambar dalam kurung. Bukti baru memakai Gambar L2.x (Lampiran 2); bukti lama yang masih dipakai tetap memakai nomor aslinya.
- Bagian yang tidak teramati ditulis apa adanya dengan frasa belum diamati (untuk performa: belum diukur). Jangan ditulis seolah-olah sudah berhasil.
- Status ditulis satu kata pada kolom Status: Sesuai, Sebagian, Tidak sesuai, atau Belum diuji.
- Istilah aktor mengikuti Tabel 4.8: visitor untuk akun pengguna biasa dan administrator untuk akun admin.

**Arti status**

| Status | Dipakai bila |
| --- | --- |
| Sesuai | Seluruh hasil yang diharapkan pada Tabel 3.7 atau 3.8 teramati |
| Sebagian | Sebagian hasil yang diharapkan teramati; sisanya tidak teramati atau tidak terpenuhi |
| Tidak sesuai | Hasil yang diharapkan tidak terjadi; tuliskan apa yang terjadi |
| Belum diuji | Skenario tidak dijalankan |

## A. Persiapan lingkungan, akun uji, dan folder bukti

Persiapan ini dilakukan sekali di awal dan menentukan apakah hasil Anda bisa diulang oleh orang lain.

**1. Jalankan tiga proses aplikasi** (sesuai Sub-bab 4.3), masing-masing di terminal sendiri:

- `php artisan serve` (porta 8000). Aplikasi dibuka di `http://127.0.0.1:8000/`.
- `npm run dev`.
- Uvicorn untuk layanan FastAPI (porta 8001). Pakai perintah yang biasa dipakai kelompok Anda, dan biarkan jendela terminalnya terlihat. Lognya dipakai pada P-03 dan UI-11.

Pemeriksaan awal: halaman `/` terbuka, lalu setelah login `/dashboard/BBCA` menampilkan grafik dan proyeksi.

**2. Peramban dan perangkat.** Sub-bab 3.5 menetapkan Chrome dan Edge versi terbaru. Catat versi yang dipakai (`chrome://version` atau `edge://version`) serta prosesor, RAM, dan sistem operasi komputer Anda. Tabel 3.5 hanya memuat spesifikasi minimum, jadi spesifikasi perangkat nyata perlu Anda tulis di Bab IV.

**3. Akun uji.** Siapkan dua sesi yang tidak saling mengeluarkan, misalnya jendela biasa untuk administrator dan jendela Incognito atau InPrivate untuk pengguna.

| Akun | Peran di basis data | Dipakai untuk |
| --- | --- | --- |
| Administrator | admin | Semua pengujian dashboard dan sisi administrator pada UI-13 |
| Pengguna | visitor | Dibuat lewat UI-02; dipakai pada penolakan akses di UI-13 dan pemeriksaan menu |

Akun yang didaftarkan lewat formulir otomatis berperan visitor (Sub-bab 4.4.1). Pakai email yang bisa Anda buka, karena kode OTP 6 digit dikirim ke email tersebut.

**4. Folder bukti.** Buat satu folder per skenario dan beri nama berkas dengan pola `ID_urutan_keterangan`, misalnya `UI-01_a_awal.png`, `UI-01_b_klik-BBNI.png`. Untuk bukti uji, ambil tangkapan layar jendela penuh yang memperlihatkan alamat `127.0.0.1:8000` dan jam sistem, tidak dipotong seperti tangkapan layar di Bab IV. Alat bantu: tangkapan layar `Win + Shift + S` (Windows) atau `Shift + Cmd + 4` (macOS); rekaman layar `Win + Alt + R` (Xbox Game Bar) atau `Shift + Cmd + 5` (macOS).

**5. Lembar catatan.** Isi satu baris setiap selesai satu skenario. Kolom Hasil Pengujian ditulis seperti kolom yang sama pada Tabel 4.8 laporan (lihat Gaya penulisan di bagian Cara memakai panduan ini): berisi apa yang terlihat, bukan kesimpulan.

| ID | Tanggal dan jam | Peramban dan versi | Akun dan emiten | Hasil Pengujian | Status | Berkas bukti |
| --- | --- | --- | --- | --- | --- | --- |
| UI-01 | 13 Desember 2026, 19.19 WIB |  |  | Dengan BBCA terpilih sebagai keadaan awal 42 hari, widget menampilkan chip BBCA · 42 hari, keterangan bahwa model terbaik BBCA membaca 42 hari perdagangan terakhir, dan area biru elektrik yang sempit (Gambar L2.1). Setelah chip BBNI dipilih, widget menampilkan BBNI · 126 hari, keterangan 126 hari perdagangan terakhir, dan area biru elektrik yang jauh lebih lebar (Gambar L2.2). Keadaan BBRI dan BMRI belum ditangkap. | Sesuai | &#91;image: image.png\]&#91;image: image.png\] |
| UI-02 |  |  |  | Halaman Verifikasi akun terbuka pada `/verify-account` dengan keterangan bahwa kode 6 digit berlaku 10 menit. Kode yang salah memunculkan pesan Kode salah. (Gambar L2.3), sedangkan kode yang benar mengarahkan ke dashboard dengan pesan Akun berhasil diverifikasi. (Gambar L2.4). | Sesuai | &#91;image: image.png\]&#91;image: image.png\] |
| UI-03 |  |  |  | Pada halaman Masuk, kata sandi yang diketik tampil sebagai teks dan label tombol menjadi Sembunyikan (Gambar L2.5). Setelah kredensial salah dikirim, muncul pesan galat global Gagal masuk. Periksa kembali email dan kata sandi Anda. serta pesan Email atau kata sandi salah. di bawah kolom email (Gambar L2.6). Pada keadaan tersembunyi, kata sandi tampil sebagai deretan titik dan tombol berlabel Lihat (Gambar L2.7). | Sesuai | &#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-04 |  |  |  | Pada `/dashboard`, keadaan pemuatan awal memperlihatkan grafik utama dan kartu proyeksi sama-sama masih berupa skeleton sementara kartu metrik walk-forward dan tabel Model terbaik sudah terisi (Gambar L2.8). Pada rekaman Performance DevTools setelah php artisan cache:clear (Gambar L2.9), frame pertama memperlihatkan kerangka seluruh halaman (Gambar L2.12), frame berikutnya memperlihatkan dropdown, kartu emiten, dan badge lookback 42 hari yang sudah tampil sementara grafik masih skeleton dan kartu proyeksi belum terlihat karena berada di luar area tampil (Gambar L2.11 dan Gambar L2.13), dan frame terakhir memperlihatkan grafik tergambar dengan kartu proyeksi terisi, yaitu Prediksi hari ke-1 (2026-11-30) Rp 6.000 (Gambar L2.10). Filmstrip pada Gambar L2.9 tidak memuat frame kosong maupun skeleton pada grafik sesudah grafik tampil. Pada percobaan lanjutan di lebar 1348 piksel setelah php artisan cache:clear dan pemilihan BBRI, grafik sudah tergambar sementara kartu proyeksi masih berupa skeleton (Gambar L2.14), sehingga urutan grafik lebih dahulu daripada proyeksi teramati. Elemen kanvas grafik (.apexcharts-canvas) dicatat pada keadaan tersebut dan dibandingkan setelah kartu proyeksi terisi, yaitu Prediksi hari ke-1 (2026-11-09) Rp 2.814 (Gambar L2.15). Hasilnya kanvas tidak sama lagi (kanvasSama false) dan induknya mencatat dua perubahan simpul anak (penggantianKanvas 2), sedangkan garis harga, sumbu, dan legenda tampak sama pada kedua tangkapan. Dengan demikian kanvas grafik diganti saat proyeksi masuk, sehingga hasil yang diharapkan berupa proyeksi muncul tanpa menggambar ulang grafik tidak terbukti. Pembacaan kode stock-prediction.blade.php menunjukkan proyeksi diperbarui dengan chart.updateSeries(..., false) pada instans grafik yang sama tanpa destroy dan new ApexCharts, sedangkan sumber ApexCharts memperlihatkan bahwa updateSeries memanggil update() yang membangun ulang elemen kanvas, sejalan dengan hasil pengukuran di atas. Kesamaan instans grafik tidak diukur langsung dan keadaan di antara Gambar L2.14 dan Gambar L2.15 tidak direkam. | Sebagian | &#91;image: image.png\]&#91;image: Preview of 1797173811840\_image.png\]&#91;image: Preview of 1797173629795\_image.png\]&#91;image: Preview of 1797173605753\_image.png\]&#91;image: Preview of 1797173593426\_image.png\]&#91;image: image.png\] *Image: grafik tergambar, proyeksi skeleton* Grafik sudah tergambar, kartu proyeksi masih skeleton, dan kanvas dicatat (bagian 1) *Image: proyeksi terisi, kanvas diganti* Kartu proyeksi terisi dan hasil pembandingan kanvas: kanvasSama false, penggantianKanvas 2 (bagian 2) |
| UI-05 |  |  |  | Pemilihan emiten diuji melalui tiga jalur, yaitu kartu emiten, dropdown pemilih, dan tombol Pilih pada tabel perbandingan model, dan ketiganya berhasil membuka dashboard emiten yang dipilih. Pada jalur tombol Pilih, baris BBNI berlabel Aktif dengan lookback 126 hari dan kartu metrik walk-forward menampilkan MAE 66,91, RMSE 88,04, dan MAPE 1,693 (Gambar L2.21), sedangkan baris BBRI berlabel Aktif dengan lookback 42 hari dan kartu metrik menampilkan MAE 58,58, RMSE 77,17, dan MAPE 1,620 (Gambar L2.22). Pada hasil akhir, badge model aktif menampilkan lookback 42 hari untuk BBCA, BBRI, dan BMRI serta 126 hari untuk BBNI, dan grafik, kartu emiten aktif, serta dropdown mengikuti pilihan (Gambar L2.16 sampai Gambar L2.19). Pada keadaan antara setelah BBNI dipilih, kartu BBNI sudah berlabel Aktif dan badge menampilkan lookback 126 hari, sedangkan area grafik dan ketiga kartu proyeksi masih berupa skeleton tanpa memuat grafik maupun angka emiten sebelumnya (Gambar L2.20). Kecepatan kemunculan skeleton tidak diukur pada skenario ini sehingga dicatat pada P-04. | Sesuai | &#91;image: image.png\]bbca<br>&#91;image: image.png\]bbni<br>&#91;image: image.png\]bbri<br>&#91;image: image.png\]bmri<br>liat ini yang baru<br>&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-06 |  |  |  | Dropdown yang dibuka tanpa pengetikan memuat kolom pencarian berpetunjuk Ketik kode atau nama bank (mis. BBCA, Mandiri) dan empat baris emiten, yaitu BBCA, BBNI, BBRI, dan BMRI, dengan badge Aktif hanya pada emiten yang sedang terpilih, yaitu BBCA pada Gambar L2.23 dan BBRI pada Gambar L2.24; pada Gambar L2.24 kartu emiten BBRI juga bertanda Aktif. Pengetikan man menyaring daftar menjadi satu baris BMRI (Gambar L2.25), bbni menjadi satu baris BBNI (Gambar L2.26), bbr menjadi satu baris BBRI (Gambar L2.27), mandiri menjadi satu baris BMRI (Gambar L2.28), dan bbri menjadi satu baris BBRI (Gambar L2.29). Pada Gambar L2.29 baris BBRI tidak memuat badge Aktif karena emiten yang terpilih saat itu adalah BBCA. Teks xzy yang tidak cocok dengan emiten mana pun menghasilkan pesan Emiten tidak ditemukan. (Gambar L2.30). Pada panel Network dengan filter Fetch/XHR, setelah pengetikan BBRI yang menyisakan satu baris BBRI, daftar hanya memuat dua permintaan update ke livewire.js, masing-masing 149 kB dalam 569 ms dan 48,4 kB dalam 15,65 detik, yang kemungkinan merupakan permintaan pemuatan awal dan proyeksi; tidak ada permintaan ketiga (Gambar L2.31). Daftar permintaan tidak dibersihkan sebelum pengetikan sehingga saat pengetikan terhadap kedua permintaan tersebut tidak terekam; pembacaan kode stock-prediction.blade.php menunjukkan penyaringan dilakukan oleh properti filtered pada Alpine di peramban sehingga tidak memerlukan permintaan ke server. | Sesuai | &#91;image\] &#91;image\] &#91;image\] &#91;image\] &#91;image\] &#91;image\] &#91;image\] &#91;image\] &#91;image\] |
| UI-07 |  |  |  | Pada 20 Januari 2026, tooltip memuat Harga aktual Rp 7.611, Prediksi LSTM Rp 7.726, Selisih Rp 116, dan Akurasi 98,48% (Gambar 4.10 pada laporan). | Sesuai |  |
| UI-08 |  |  |  | Pada horizon 5 hari bursa (2026-11-30 s.d. 2026-12-04), kartu Prediksi hari ke-5 menampilkan Rp 6.012, tabel rincian memuat lima baris, dan garis proyeksi hijau putus-putus tampil pada grafik (Gambar L2.32); pada horizon 3 hari bursa (2026-11-30 s.d. 2026-12-02) kartu menampilkan Prediksi hari ke-3 (2026-12-02) Rp 6.004 (Gambar L2.9). Jumlah permintaan ke layanan model saat slider digeser belum diamati. | Sebagian | *Image* |
| UI-09 |  |  |  | Dengan keempat garis SMA dan SnR aktif, rentang 3M, 6M, 1Y, dan All masing-masing menampilkan ketiga panel (harga, volume, dan MACD) dengan rentang tanggal yang sama, yaitu 31 Agustus sampai 23 November, 8 Juni sampai 23 November, Desember 2025 sampai November 2026, dan Januari 2022 hingga akhir data (Gambar L2.33 sampai Gambar L2.36). Label support dan resistance saling menumpuk pada rentang 6M, 1Y, dan All. | Sesuai | &#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-10 |  |  |  | Tombol Unduh CSV menghasilkan berkas prediksi\_BBCA\_lookback42.csv (11,5 KB) dan prediksi\_BBNI\_lookback126.csv (11,2 KB), keduanya berstatus Done pada daftar unduhan peramban; tautan tombol pada BBNI mengarah ke /export/BBNI/126/csv (Gambar L2.37). Berkas BBNI terbuka di Excel dengan baris komentar saham=BBNI dan lookback=126, metrik walk-forward dan holdout, serta kolom tanggal, fase, fold, harga\_aktual, harga\_prediksi, abs\_error, dan pct\_error (Gambar L2.38); nilai wfv\_mae 66,906, wfv\_rmse 88,0354, wfv\_mape 1,6931, dan holdout\_mape 1,5322 sama dengan nilai BBNI pada tabel perbandingan (66,91; 88,04; 1,693; dan 1,532). Tombol Unduh PDF pada BBCA menghasilkan berkas prediksi\_BBCA\_lookback42 (1).pdf (889 KB) berstatus Done dengan tautan /export/BBCA/42/pdf (Gambar L2.39); berkas terbuka tanpa galat dengan judul Laporan prediksi BBCA - lookback 42 hari, tujuh halaman, ringkasan metrik walk-forward dan final holdout (MAE 105,5734 dan 106,6281; RMSE 137,8884 dan 148,3595; MAPE 1,2448 dan 1,7082), serta tabel tanggal, fase, aktual, prediksi, dan error (Gambar L2.40). Isi berkas CSV BBCA dan unduhan PDF BBNI belum diamati. | Sesuai | &#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-11 |  |  |  | Setelah proses Uvicorn dihentikan (Gambar L2.41) dan dashboard BBCA dimuat ulang, grafik Harga aktual dengan garis Prediksi LSTM fase holdout dan penanda Final holdout, badge Model aktif: lookback 42 hari perdagangan, serta tiga kartu metrik walk-forward beserta nilai final holdout (MAE 105,57 dan 106,63; RMSE 137,89 dan 148,36; MAPE 1,245 dan 1,708) tetap tampil (Gambar L2.42). Tabel Model terbaik dan tabel perbandingan empat emiten tetap terisi dengan nilai yang sama seperti pada Tabel 3.3 (Gambar L2.43), dan ketiga panel analisis teknikal (harga, volume, dan MACD) tetap tampil pada rentang 6M (Gambar L2.44). Panel proyeksi tidak memuat kartu, tabel, maupun garis proyeksi, melainkan pesan Layanan prediksi Python belum aktif atau belum merespons. Grafik di atas tetap memakai hasil yang tersimpan; panel menampilkan pesan, bukan skeleton pemuatan. Setelah Uvicorn dihidupkan kembali (Gambar L2.45), kartu proyeksi tampil lagi dengan Prediksi hari ke-1 (2026-11-30) Rp 6.000 dan akurasi model 98,29% (Gambar L2.46), sedangkan metrik, tabel, dan panel analisis teknikal sama dengan keadaan sebelumnya (Gambar L2.47 dan Gambar L2.48). | Sesuai | &#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]ini saat uvicorn mati analsis teknikalnya<br>&#91;image: image.png\]uvicorn dihidupkan<br>&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-12 |  |  |  | Pada pengujian awal dengan emulasi DevTools perangkat iPhone 16 Pro Max (440 × 956), drawer menu terbuka tetapi hanya memuat tautan Tentang proyek, Saham, dan Fitur, sedangkan tautan Dashboard, Kelola model, Kelola dataset, dan tombol Keluar hanya berada pada bilah desktop yang disembunyikan di bawah breakpoint md pada berkas resources/views/components/layouts/app.blade.php, sehingga pengguna yang telah masuk tidak memiliki tautan tersebut pada tampilan seluler. Temuan ini diperbaiki dengan menambahkan blok untuk pengguna yang telah masuk pada drawer, kemudian pengujian diulang. Pada pengujian ulang, drawer pada sesi visitor memuat ketiga tautan awal, Dashboard, dan tombol Keluar, dengan halaman dashboard BBCA yang menampilkan badge model aktif, tombol unduh, dan grafik penuh pada lebar kartu, tetapi legenda Prediksi LSTM terpotong sebagian oleh ikon toolbar grafik (Gambar L2.49); pada sesi pengunjung yang belum masuk, drawer memuat ketiga tautan awal serta tombol Masuk dan Daftar, dan halaman landing menyesuaikan lebar layar, yaitu judul membungkus ke empat baris, kedua tombol berdampingan, dan pilihan emiten tersusun dua baris (Gambar L2.50); pada sesi administrator, drawer memuat pula Kelola model dan Kelola dataset, dan kartu emiten pada dashboard tersusun satu kolom (Gambar L2.51). Pemeriksaan document.documentElement.scrollWidth <= innerWidth pada dashboard menghasilkan true, yang menandakan tidak ada gulir horizontal pada lebar 440 px. Pengujian hanya memakai emulasi DevTools tanpa perangkat nyata, sedangkan fungsi tombol Keluar pada drawer, drawer pada halaman Masuk, dan lebar tablet belum diamati. | Sesuai | &#91;image\]&#91;image\]&#91;image\]ketiganya sudah di test untuk log out dan login semua drawer yang tampil dan navbar yang diklik jalan semua |
| UI-13 |  |  |  | Pada sesi visitor, bilah navigasi hanya memuat Tentang proyek, Saham, Fitur, Dashboard, dan Keluar sehingga menu Kelola model dan Kelola dataset tidak tampil (Gambar L2.52), sedangkan pada sesi administrator kedua menu tampil (Gambar L2.53); pengunjung yang belum masuk hanya melihat menu Masuk dan Daftar (Gambar L2.54). Alamat /admin/models yang diketik langsung tanpa masuk dialihkan ke halaman Masuk (Gambar L2.58 dan L2.59), sedangkan alamat /admin/models dan /admin/datasets yang dibuka pada sesi visitor menampilkan halaman Forbidden dengan pesan 403 Halaman ini hanya untuk administrator. (Gambar L2.60 dan L2.61). Pada sesi administrator, halaman Kelola pre-trained model menampilkan tabel empat emiten berlogo dengan tombol Tambah model, Ubah, dan Hapus (Gambar L2.62), halaman Kelola dataset OHLCV menampilkan tabel empat emiten berlogo dengan tombol Update, CSV, Hapus, dan Tarik data (Gambar L2.63), dan tombol Tambah model membuka formulir berisi pilihan emiten dan lookback window, unggahan model, scaler, dan metadata, kolom metrik opsional, serta tombol Simpan model dan Batal (Gambar L2.64). | Sesuai | &#91;image: image.png\]berikut adalah capture pengguna dan admin&#91;image: image.png\]&#91;image: image.png\]sebelum login atau daftar<br>&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\]sudah login pengguna<br>&#91;image: image.png\]&#91;image: image.png\]login admin&#91;image: image.png\]&#91;image: image.png\]&#91;image: image.png\] |
| UI-14 |  |  |  | Pada emulasi iPhone 16 Pro Max (440×956), pemilihan emiten membuat sebuah DIV bernilai aria-busy=true pada 24.038 ms, dan atribut pada DIV yang memuat kartu Prediksi hari ke-1 dihapus pada 45.365 ms setelah proyeksi selesai dimuat (Gambar L2.65); atribut dihapus, bukan diubah menjadi false, yang setara dengan nilai bawaan ARIA. Kueri atribut saat proyeksi dimuat mendaftar tiga kontainer ber-aria-busy=true, yaitu dua DIV absolute inset-4 dan satu DIV tanpa kelas (Gambar L2.66); setelah halaman selesai dimuat ketiganya masih ber-aria-busy=true tetapi tidak tampil (Gambar L2.72), sehingga atribut pada ketiga kontainer tersebut tidak dihapus dan elemennya hanya tersembunyi. Log yang sama memuat baris aria-expanded=false berulang pada tombol Menu tanpa perubahan nilai (Gambar L2.65). Dropdown emiten berubah aria-expanded=true pada 66.311 ms dan false pada 69.728 ms (Gambar L2.67), sedangkan tombol hamburger berubah true pada 80.855 ms dan false pada 83.225 ms dengan label tetap Buka menu pada kedua keadaan (Gambar L2.68). Pada halaman Masuk dengan email dan kata sandi yang salah, banner Gagal masuk memakai role=alert dan kolom email memakai aria-invalid=true dengan pesan Email atau kata sandi salah (Gambar L2.69); formulir Daftar dan keadaan sebelum salah isi tidak diamati. Dashboard memuat empat DIV role=status yang kosong saat tidak ada pesan (Gambar L2.70); isi pesan pada elemen tersebut belum diamati. Dengan emulasi reduce motion pada DevTools, kilau skeleton berubah dari shimmer berdurasi 1,4 detik menjadi none, properti transisi tombol dari all menjadi none (durasi 0,2 detik tidak berubah), dan gulir dari smooth menjadi auto (Gambar L2.71). Nilai tersebut dibaca dari gaya komputasi dan, karena tidak ada skeleton yang tampil saat pembacaan reduce, berasal dari aturan CSS, bukan dari animasi yang sedang berjalan. Pengaturan reduce motion pada sistem operasi, pengamatan visual gerak, dan pembaca layar belum diuji, dan pemeriksaan ini merupakan daftar periksa dasar, bukan penilaian kepatuhan WCAG. | Sesuai | *Image: aria-busy log* aria-busy: log perubahan atribut (true saat memuat, dihapus saat selesai) *Image: aria-busy kontainer* aria-busy: kontainer yang ber-aria-busy saat memuat (baris skeleton dan animasiBerjalan pada tangkapan ini tidak dipakai) *Image: aria-expanded dropdown* aria-expanded: dropdown emiten (true lalu false) *Image: aria-expanded hamburger* aria-expanded: tombol hamburger (true lalu false) *Image: aria-invalid dan role alert* aria-invalid dan role=alert: login gagal *Image: role status* role=status pada dashboard *Image: reduce motion* Reduce motion: normal dan reduce pada satu konsol *Image: aria-busy setelah dimuat* aria-busy: kueri setelah halaman selesai dimuat (ketiga kontainer masih ber-aria-busy=true tetapi tidak tampil) |
| UI-15 |  |  |  | Tabel perbandingan model aktif keempat emiten memuat lookback, MAE, RMSE, MAPE walk-forward, dan MAPE holdout yang identik dengan Tabel 3.3 (Gambar L2.43), dan kartu metrik serta tabel Model terbaik BBCA menampilkan nilai yang sama (Gambar L2.42 dan Gambar L2.43). Kartu akurasi menampilkan MAPE 1,71% dan MAE Rp 107, yaitu MAPE holdout 1,708 dan MAE holdout 106,63 setelah pembulatan (Gambar L2.46). Halaman Kelola model menampilkan lookback 42, 42, 42, dan 126 hari serta MAPE walk-forward 1,245; 1,620; 1,639; dan 1,693 untuk BBCA, BBRI, BMRI, dan BBNI, sama dengan Tabel 3.3 (Gambar L2.56). | Sesuai |  |
| UI-16 |  |  |  | Pada horizon 5 hari bursa, kenaikan Rp 12 terhadap penutupan aktual Rp 6.000 setara 0,20%, dan selisih persen pada tabel rincian (0,00%; 0,03%; 0,07%; 0,13%; dan 0,20%) sama dengan hasil hitung ulang (Gambar L2.32). Kartu akurasi 98,29% sama dengan 100% dikurangi MAPE holdout 1,71% (Gambar L2.46). Hitung ulang akurasi tooltip mengikuti laporan: selisih Rp 116 terhadap harga aktual Rp 7.611 menghasilkan APE 1,52% dan akurasi 98,48% (Gambar 4.10 pada laporan). | Sesuai |  |
| P-01 | 28 Desember 2026, 01.34 WIB | Chrome 159.0.8154.113 | administrator; BBCA, BBRI, BMRI, BBNI | Rata-rata waktu hingga grafik utama tampil dari tiga ulangan per emiten adalah 1,78 s (BBCA), 1,66 s (BBRI), 1,64 s (BMRI), 1,71 s (BBNI), dengan nilai tertinggi 2,02 s, seluruhnya di bawah sasaran 5 detik. Setelah npm run build, rata-rata BBCA 1,70 s (Tabel L2.1, Gambar L2.73 sampai L2.80). | Sesuai | Gambar L2.73 sampai L2.80; bukti_uji/performa_devtools/P-01/ dan P-01_build/ |
| P-02 | 28 Desember 2026, 01.34 WIB | Chrome 159.0.8154.113 | administrator; BBCA, BBRI, BMRI, BBNI | Skeleton tampil lebih dahulu daripada grafik utama pada 12 dari 12 ulangan, dan grafik utama tampil sebelum proyeksi pada 12 dari 12 ulangan, termasuk BBNI. Proyeksi muncul pada 2,32 s sampai 2,76 s setelah halaman dibuka. Tab Payload menunjukkan proyeksi diminta lewat loadForecast, yang dikirim setelah grafik selesai dirender di kode, saat skeleton masih memudar (137 ms sampai 144 ms sebelum grafik terlihat utuh di layar). Pada kondisi hangat BBCA, proyeksi tiba pada 2,06 s. Pada pengukuran sebelumnya proyeksi BBNI tidak muncul; pemanggilan model di layanan Python diperbaiki lalu diukur ulang (Gambar L2.81 sampai L2.88). | Sesuai | Gambar L2.81 sampai L2.88; bukti_uji/performa_devtools/P-02/ dan P-02_hangat/ |
| P-03 | 25 Desember 2026, 00.35 WIB | Chrome 159.0.8154.113 | administrator; BBCA | Pada tiga percobaan penggeseran slider dari 1 ke 20, tercatat 19 permintaan Livewire per percobaan tanpa panggilan loadForecast dan tanpa baris /predict baru pada log Uvicorn, sedangkan pemuatan awal mencatat 1 baris /predict sebagai pembanding (Tabel L2.2, Gambar L2.89 sampai L2.92). | Sesuai | Gambar L2.89 sampai L2.92; bukti_uji/performa_devtools/P-03/ |
| P-04 | 28 Desember 2026, 01.43 WIB | Chrome 159.0.8154.113 | administrator; BBCA, BBNI, BBRI, BMRI | Skeleton tampil 115 ms sampai 123 ms setelah klik pada seluruh 9 pergantian, di bawah batas 1 detik yang ditetapkan sebelum pengukuran. Data BBNI, BBRI, dan BMRI termuat lengkap, termasuk proyeksi, rata-rata 1,78 s, 1,56 s, dan 1,55 s setelah klik. Pada pengukuran sebelumnya proyeksi BBNI gagal tampil; pemanggilan model di layanan Python diperbaiki lalu diukur ulang (Tabel L2.3, Gambar L2.93 sampai L2.98). | Sesuai | Gambar L2.93 sampai L2.98; bukti_uji/performa_devtools/P-04/ |
| P-05 | 25 Desember 2026, 00.41 WIB | Chrome 159.0.8154.113 | administrator; BBCA, BBRI, BMRI, BBNI | Rata-rata FCP dari tiga ulangan Lighthouse (preset desktop) adalah 0,739 s (BBCA), 0,735 s (BBRI), 0,744 s (BMRI), 0,735 s (BBNI), dan LCP bernilai sama; setelah npm run build, FCP dan LCP BBCA 0,456 s. Elemen LCP adalah paragraf pengantar halaman, bukan grafik utama (Tabel L2.4, Gambar L2.99 sampai L2.104). | Sesuai | Gambar L2.99 sampai L2.104; bukti_uji/performa_devtools/P-05/ dan P-05_build/ |

## B. Pengujian black-box UI-01 sampai UI-16

Setiap skenario di bawah memuat langkah, hal yang diamati, bukti yang diambil, dan syarat status. Kalimat bertanda kurung siku pada Contoh isian adalah kerangka, bukan hasil: ganti isinya dengan pengamatan Anda.

### UI-01 · Widget lookback pada halaman landing

**Masukan (Tabel 3.7):** klik tombol BBRI lalu BBNI. **Harapan:** lebar area lookback pada SVG berubah (42 hari ke 126 hari) dan keterangan terbarui.

1. Buka `http://127.0.0.1:8000/` tanpa login dan tunggu hero termuat. Tangkap keadaan awal (BBCA, 42 hari).
2. Klik BBRI. Tangkap, lalu catat keterangan lookback dan lebar area.
3. Klik BBNI. Tangkap, lalu catat keterangan dan lebar area.
4. Klik BBCA dan BMRI juga agar keempat emiten tercatat.

**Amati:** menurut Bab IV, lookback BBCA, BBRI, dan BMRI adalah 42 hari dan BBNI 126 hari, dan widget mengubah lebar elemen pada SVG saat tombol dipilih. Bila lebar area mengikuti nilai lookback, lebarnya sama untuk ketiga emiten berlookback 42 hari dan berbeda pada BBNI. Catat apa yang benar-benar terlihat pada setiap emiten, termasuk bila lebar tidak berubah pada BBRI sementara keterangannya berubah.

**Status:** Sesuai bila keterangan berubah pada setiap emiten dan lebar area melebar pada BBNI. Sebagian bila hanya salah satunya teramati.

**Contoh isian:** Pada keadaan awal widget menampilkan \[emiten, lookback\]. Setelah klik BBNI, lebar area berubah dari \[..\] ke \[..\] dan keterangan menjadi \[..\] (Gambar L2.\[x\]).

### UI-02 · Registrasi dan verifikasi OTP

**Masukan:** isi formulir signup, lalu masukkan kode OTP 6 digit benar dan salah. **Harapan:** diarahkan ke halaman OTP; kode benar diterima; kode salah memunculkan pesan galat.

1. Pastikan Anda keluar dari akun, lalu buka halaman Daftar (judul Buat akun).
2. Isi Nama, Email yang bisa Anda buka, Kata sandi minimal 8 karakter, dan Ulangi kata sandi. Klik Daftar. Tangkap halaman yang muncul.
3. Ambil kode 6 digit dari email. Bila tidak masuk, periksa folder spam, lalu pengaturan surel di berkas `.env` (misalnya `MAIL_MAILER`). Bila drivernya `log`, isi surel tercatat di `storage/logs/laravel.log`.
4. Masukkan kode yang salah (6 digit berbeda dari yang dikirim). Tangkap pesan galat.
5. Masukkan kode yang benar. Tangkap hasilnya.

**Amati dan catat:** apakah Daftar mengarah ke halaman OTP, teks persis pesan galat, dan halaman tujuan setelah kode benar. Bila ada batas percobaan atau masa berlaku kode, catat.

**Status:** Sesuai bila ketiga hasil terjadi. Akun yang terbentuk berperan visitor dan dipakai pada UI-13.

### UI-03 · Login dan tombol kata sandi

**Masukan:** klik Lihat dan Sembunyikan; kirim kredensial salah. **Harapan:** kata sandi tampil dan tersembunyi bergantian; galat global muncul.

1. Keluar dari akun, lalu buka halaman Masuk.
2. Ketik beberapa karakter pada kolom Kata sandi. Klik Lihat dan tangkap (karakter terbaca). Klik lagi dan tangkap (karakter tersembunyi). Catat label tombol pada setiap keadaan.
3. Kirim email terdaftar dengan kata sandi salah. Tangkap pesan galat global dan catat teksnya.
4. Masuk dengan kredensial benar untuk melanjutkan pengujian.

**Status:** Sesuai bila tombol bergantian dan galat global muncul. Sebagian bila hanya salah satu.

### UI-04 · Pemuatan dua tahap

**Masukan:** buka `/dashboard/BBCA`. **Harapan:** skeleton tampil lebih dahulu, grafik utama menyusul, lalu garis proyeksi muncul tanpa menggambar ulang grafik.

Tangkapan layar statis tidak bisa membuktikan urutan, jadi gunakan rekaman layar.

1. Di terminal Laravel jalankan `php artisan cache:clear`. Cache proyeksi berlaku 10 menit; bila terisi, proyeksi tiba hampir bersamaan dengan grafik dan urutannya sulit dilihat. Perintah ini tidak menghapus akun.
2. Login sebagai administrator, mulai rekaman layar, lalu buka `/dashboard/BBCA`.
3. Hentikan rekaman setelah garis hijau putus-putus muncul.
4. Putar ulang per frame (di VLC, tombol `E` maju satu frame) dan catat urutan: (a) skeleton, (b) grafik utama, (c) garis proyeksi.
5. Perhatikan apakah grafik utama berkedip atau hilang saat proyeksi muncul.

**Status:** Sesuai bila urutan a, b, c teramati dan grafik utama tidak digambar ulang. Bila halaman terlalu cepat untuk diamati, ulangi dengan rekaman Performance di DevTools (bagian C, P-02) dan sebut alat yang dipakai.

### UI-05 · Pergantian emiten

**Masukan:** pilih BBNI melalui kartu atau dropdown. **Harapan:** skeleton aktif segera, proyeksi lama dikosongkan, data BBNI dengan lookback 126 hari termuat.

1. Login sebagai administrator dan buka `/dashboard/BBCA` hingga proyeksi tampil. Mulai rekaman layar.
2. Klik kartu BBNI. Amati urutan: skeleton aktif, garis dan tabel proyeksi BBCA hilang, data BBNI muncul.
3. Ulangi lewat dropdown dengan memilih BBRI, lalu lewat tombol Pilih pada tabel perbandingan dengan memilih BMRI.
4. Setelah setiap emiten termuat, tangkap layar dan isi tabel di bawah.

| Emiten | Badge lookback yang tampil | Kartu metrik tampil | Proyeksi tampil |
| --- | --- | --- | --- |
| BBCA | Model aktif: lookback 42 hari perdagangan |  |  |
| BBRI | Model aktif: lookback 42 hari perdagangan |  |  |
| BMRI | Model aktif: lookback 42 hari perdagangan |  |  |
| BBNI | Model aktif: lookback 126 hari perdagangan |  |  |

**Amati:** badge Model aktif seharusnya 126 hari untuk BBNI dan 42 hari untuk tiga emiten lain (Tabel 3.3). Tabel ini sekaligus melengkapi keterbatasan nomor 2 pada Sub-bab 4.5.4, yang menyebut bahwa sebagian besar dashboard hanya terekam untuk BBCA.

**Status:** Sesuai bila ketiga hasil yang diharapkan teramati pada pergantian yang Anda uji. Sebutkan emiten dan jalur pergantian yang diuji.

### UI-06 · Pencarian emiten

**Masukan:** ketik Mandiri, lalu BBRI. **Harapan:** daftar tersaring sesuai nama atau kode; emiten aktif bertanda Aktif.

1. Buka dropdown pemilih emiten. Tangkap keadaan awal: kolom pencarian berpetunjuk Ketik kode atau nama bank, empat emiten, badge Aktif pada emiten aktif.
2. Ketik `Mandiri`. Tangkap daftar yang tersisa.
3. Hapus teks, ketik `BBRI`. Tangkap daftar yang tersisa.
4. Ketik teks yang tidak cocok dengan emiten mana pun (misalnya `xyz`) dan catat perilakunya.
5. Dengan DevTools Network terbuka (filter Fetch/XHR), pastikan mengetik tidak memicu permintaan baru. Sub-bab 4.4.2 menyatakan penyaringan berjalan di peramban.

**Status:** Sesuai bila daftar tersaring benar untuk kedua masukan dan badge Aktif tampak pada emiten aktif.

### UI-07 · Tooltip grafik utama

Sudah berstatus Sesuai pada Tabel 4.8 (tanggal 20 Januari 2026, Gambar 4.10), jadi tidak wajib diuji ulang. Bila ingin memperkuat, arahkan kursor ke tanggal pada fase holdout untuk emiten lain, tangkap tooltip-nya, dan tambahkan satu kalimat di kolom hasil. Tooltip di sisi kiri penanda Final holdout memang tidak memuat Selisih dan Akurasi (Sub-bab 4.4.2); itu bukan kegagalan.

### UI-08 · Slider horizon

**Masukan:** geser slider dari 1 ke 20. **Harapan:** kartu ringkasan, tabel rincian, dan garis proyeksi menyesuaikan horizon tanpa permintaan baru ke layanan model.

1. Buka `/dashboard/BBCA` dan tunggu proyeksi tampil. Biarkan jendela terminal Uvicorn terlihat.
2. Buka DevTools (`F12`), tab Network, filter Fetch/XHR, lalu klik ikon Clear.
3. Geser slider ke 1, 6, dan 20 (dan satu kali kembali ke 1). Pada setiap nilai tangkap: keterangan Horizon, kartu Prediksi hari ke-N, jumlah baris tabel rincian, dan ujung garis proyeksi.
4. Hitung permintaan baru pada Network dan lihat apakah log Uvicorn mendapat baris baru. Cara membaca keduanya dijelaskan pada P-03.

**Status:** Sesuai bila ketiga komponen menyesuaikan pada setiap nilai dan layanan model tidak dipanggil. Permintaan Livewire ke Laravel boleh muncul; yang dilarang hanya permintaan baru ke layanan model.

### UI-09 · Panel analisis teknikal

**Masukan:** aktifkan SMA 20 dan SnR; ubah rentang 3M, 6M, 1Y, All. **Harapan:** tiga panel diperbarui serempak dan responsif.

1. Gulir ke panel analisis teknikal. Aktifkan SMA 20 dan Tampilkan SnR.
2. Klik 3M, lalu 6M, 1Y, dan All. Setelah tiap klik, tangkap ketiga panel (harga, volume, MACD) dan pastikan rentang tanggalnya berubah bersamaan.
3. Nyalakan dan matikan SMA 7, 14, dan 50. Catat garis yang muncul dan hilang.
4. Tekan `Ctrl` sambil menggulir pada panel harga. Pastikan panel volume dan MACD ikut berubah rentang.
5. Dengan Network terbuka, pastikan tidak ada permintaan HTTP baru saat mengganti rentang dan SMA (Sub-bab 4.4.3).

**Catat juga:** pada rentang mana label support dan resistance saling menumpuk. Temuan ini berkaitan dengan keterbatasan nomor 4.

**Status:** Sesuai bila keempat rentang dan keempat SMA bekerja dan ketiga panel selalu serempak.

### UI-10 · Ekspor laporan

**Masukan:** klik Unduh CSV dan Unduh PDF. **Harapan:** berkas CSV dan PDF berhasil terunduh.

1. Pada header detail emiten BBCA, klik Unduh CSV, lalu Unduh PDF. Tangkap daftar unduhan peramban yang memperlihatkan nama dan ukuran berkas.
2. Buka CSV (Notepad atau Excel). Menurut Sub-bab 4.4.3, berkas diawali UTF-8 BOM, memuat metadata metrik pada baris berawalan `#`, dan berkolom tanggal, fase, fold, harga\_aktual, harga\_prediksi, abs\_error, dan pct\_error. Cocokkan dan tangkap sepuluh baris pertama.
3. Buka PDF. Cocokkan bahwa isinya memuat metrik walk-forward dan holdout serta daftar prediksi holdout dan forecast. Tangkap halaman pertama.
4. Ulangi untuk BBNI (lookback 126) dan catat apakah nama berkas dan isi mengikuti emiten serta lookback yang tampil.

**Status:** Sesuai bila CSV dan PDF terunduh dan terbuka tanpa galat. Sebagian bila salah satu gagal. Simpan CSV BBCA; berkas ini dipakai pada UI-16.

### UI-11 · Ketahanan saat layanan model mati

**Masukan:** hentikan layanan FastAPI lalu buka dashboard. **Harapan:** grafik historis, metrik, dan analisis teknikal tetap tampil.

Kerjakan ini terakhir.

1. Di terminal Laravel jalankan `php artisan cache:clear`. Tanpa ini, proyeksi yang tersimpan 10 menit bisa menutupi keadaan layanan mati.
2. Hentikan Uvicorn dengan `Ctrl + C` di terminalnya. Tangkap terminal yang menunjukkan layanan berhenti.
3. Login sebagai administrator dan buka `/dashboard/BBCA` dengan `Ctrl + Shift + R`. Tunggu hingga halaman berhenti memuat.
4. Periksa dan tangkap: grafik historis (aktual dan prediksi fase holdout), tiga kartu metrik, tabel perbandingan, dan tiga panel analisis teknikal.
5. Catat apa yang terjadi pada panel proyeksi (kosong, pesan galat, atau skeleton yang terus berputar) dan apakah halaman tampak menggantung.
6. Hidupkan kembali Uvicorn, muat ulang, dan pastikan proyeksi kembali tampil.

**Status:** Sesuai bila keempat komponen tetap tampil. Perilaku panel proyeksi dicatat sebagai temuan, bukan sebagai syarat status. Skeleton yang berputar tanpa akhir, bila terjadi, layak masuk Sub-bab 4.5.4.

### UI-12 · Responsivitas

**Masukan:** perkecil lebar layar ke ukuran seluler dan buka menu. **Harapan:** menu drawer terbuka dan tata letak menyesuaikan.

1. Buka DevTools lalu aktifkan device toolbar (`Ctrl + Shift + M`). Pilih satu ukuran ponsel dari daftar, catat namanya, lalu coba juga satu lebar tablet.
2. Buka `/`, `/login`, dan `/dashboard/BBCA` (login lebih dulu). Pada setiap halaman, klik ikon menu dan tangkap drawer yang terbuka, lalu tutup lagi.
3. Periksa dan tangkap: tidak ada gulir horizontal pada halaman, kartu emiten tersusun ulang, grafik tidak terpotong, dan tabel punya bilah gulir.
4. Ponsel nyata bersifat opsional tetapi Tabel 3.5 mencantumkannya. Jalankan `php artisan serve --host=0.0.0.0`, buka alamat IP komputer dari ponsel pada Wi-Fi yang sama. Bila halaman tampil tanpa gaya, penyebabnya server Vite; jalankan `npm run build`, hentikan `npm run dev`, lalu ulangi.

**Status:** Sesuai bila drawer terbuka dan tata letak menyesuaikan pada halaman yang diuji. Bila hanya emulasi yang dipakai, tulis "diuji dengan emulasi DevTools" pada hasil; emulasi tidak menggantikan perangkat nyata.

### UI-13 · Halaman administrator

**Masukan:** buka kelola model dan kelola dataset sebagai administrator dan sebagai visitor. **Harapan:** administrator melihat tabel berlogo dan formulir; visitor ditolak.

1. Sebagai administrator, buka `/admin/models` dan `/admin/datasets`. Tangkap tabel berlogo dan formulir pada masing-masing halaman.
2. Sebagai pengguna (sesi Incognito, akun dari UI-02), periksa bilah navigasi dan tangkap: menu Kelola model dan Kelola dataset seharusnya tidak muncul (Tabel 4.1).
3. Ketik langsung `/admin/models` lalu `/admin/datasets` pada alamat. Tangkap hasilnya beserta kode status pada kolom Status di DevTools Network.
4. Opsional: buka kedua alamat tanpa login dan catat perilakunya.

**Hati-hati:** jangan klik Hapus pada baris model, karena aksi itu menghapus rekaman model, prediksi terkait, dan berkas modelnya (Sub-bab 4.4.4). Jangan kirim formulir Tambah atau Ubah model; cukup amati tampilannya.

**Status:** Sesuai bila administrator melihat kedua halaman dan visitor ditolak pada kedua alamat. Tuliskan bentuk penolakannya (misalnya halaman galat dengan kode tertentu atau pengalihan), sesuai yang Anda lihat.

### UI-14 · Daftar periksa aksesibilitas dasar

**Masukan:** inspeksi atribut aria-busy, aria-expanded, aria-invalid, dan role saat memuat, membuka menu, dan salah isi formulir; aktifkan pengaturan reduce motion. **Harapan:** atribut sesuai keadaan elemen; animasi kilau, gulir halus, dan transisi tombol nonaktif.

**Bagian 1: atribut ARIA.** Buka DevTools, tab Console. Chrome meminta Anda mengetik `allow pasting` sebelum bisa menempel kode. Tempel cuplikan berikut; ia hanya mencatat perubahan atribut ke konsol dan tidak mengubah aplikasi.

```js
new MutationObserver(m => m.forEach(r => console.log(
  Math.round(performance.now()) + ' ms', r.target.tagName,
  r.attributeName + '=' + r.target.getAttribute(r.attributeName)
))).observe(document.body, {subtree: true, attributes: true,
  attributeFilter: ['aria-busy', 'aria-expanded', 'aria-invalid']});
```

1. Pada dashboard, ganti emiten. Konsol seharusnya mencatat `aria-busy=true` saat memuat dan `aria-busy=false` sesudahnya.
2. Buka dan tutup dropdown emiten, dan menu drawer pada tampilan seluler. Catat `aria-expanded=true` dan `false`.
3. Pindah ke halaman Masuk, tempel ulang cuplikan (pindah halaman penuh menghapusnya), lalu kirim formulir yang salah. Catat `aria-invalid=true` pada kolom bergalat.
4. Saat pesan galat atau status tampil, ketik `document.querySelectorAll('[role="alert"], [role="status"]')` pada konsol dan catat elemen yang terdaftar.

**Bagian 2: reduce motion.** Tekan `Ctrl + Shift + P` di DevTools, ketik Rendering, pilih Show Rendering, lalu setel Emulate CSS media feature prefers-reduced-motion ke reduce. Ganti emiten dan arahkan kursor ke tombol. Amati bahwa kilau skeleton berhenti, tombol tidak terangkat saat hover, dan gulir tidak halus. Skenario menyebut pengaturan sistem operasi; bila Anda memakainya, di Windows 11 buka Pengaturan, Aksesibilitas, Efek visual, lalu matikan Efek animasi (di macOS: Pengaturan Sistem, Aksesibilitas, Tampilan, Kurangi gerakan). Catat metode yang Anda pakai.

| Butir | Pemicu | Yang diharapkan | Teramati |
| --- | --- | --- | --- |
| aria-busy | Memuat atau ganti emiten | true saat memuat, false sesudahnya |  |
| aria-expanded | Buka dan tutup dropdown atau menu | true saat terbuka, false saat tertutup |  |
| aria-invalid | Kolom isian salah | true pada kolom bergalat |  |
| role alert dan status | Pesan galat dan pesan status | Elemen pesan berperan alert atau status |  |
| reduce motion | Emulasi atau pengaturan sistem | Kilau, gulir halus, dan transisi tombol nonaktif |  |

**Status:** Sesuai bila kelima butir terpenuhi, Sebagian bila sebagian. Pemeriksaan ini tetap daftar periksa dasar dan bukan audit WCAG penuh, sehingga laporan tidak boleh menyimpulkan kepatuhan WCAG dari hasil ini (Sub-bab 4.5.3).

### UI-15 · Konsistensi nilai metrik model

Sudah berstatus Sesuai (Tabel 4.9, dua puluh nilai identik dengan Tabel 3.3). Untuk memperkuat, tambahkan satu pemeriksaan pada kartu metrik BBRI, BMRI, dan BBNI saat Anda mengerjakan UI-05, serta metadata metrik pada CSV dan PDF dari UI-10. Tulis hasilnya sebagai satu kalimat tambahan pada kolom hasil.

### UI-16 · Konsistensi perhitungan pada tampilan

Sudah berstatus Sesuai. Pengujian dinamis ini dapat menyelesaikan satu hal yang masih berstatus dugaan, yaitu selisih Rp 1 pada tooltip tanggal 20 Januari 2026 (Rp 116 pada tooltip, sedangkan 7.726 − 7.611 = 115).

1. Buka CSV BBCA dari UI-10 dan cari baris tanggal 2026-01-20 pada fase holdout.
2. Ambil harga\_aktual dan harga\_prediksi sebagaimana tertulis di berkas. Bila ada desimal, jangan dibulatkan.
3. Hitung prediksi dikurangi aktual, lalu APE = |A − F| / A × 100% dan akurasi = 100% − APE (Persamaan 6 dan 7).
4. Bandingkan dengan tooltip: selisih Rp 116 dan akurasi 98,48%.

**Hasilnya:** bila selisih tak dibulatkan itu membulat menjadi 116, penyebab pembulatan tampilan terkonfirmasi dan kalimat "kemungkinan" pada Sub-bab 4.5.2 dapat diganti dengan angka dari berkas. Bila tidak, tulis temuan itu apa adanya.

## C. Pengukuran performa P-01 sampai P-05

Semua angka performa harus berasal dari alat ukur (Chrome DevTools dan Lighthouse), diulang tiga kali per emiten, dan dilaporkan sebagai rata-rata, sesuai Sub-bab 3.5.2. Sasarannya halaman dashboard termuat kurang dari 5 detik, diukur sejak halaman dibuka sampai grafik utama tampil.

### Kondisi pengukuran

Tulis kondisi berikut di Bab IV; dosen pembimbing hampir pasti menanyakannya.

- Jendela Incognito atau InPrivate tanpa ekstensi, login sebagai administrator lebih dulu (dashboard dilindungi middleware auth dan verified). Tutup aplikasi berat lain dan colok daya laptop.
- DevTools: tab Network, centang Disable cache dan setel throttling ke No throttling. Pada tab Performance setel CPU ke No throttling.
- Ketiga proses aplikasi berjalan seperti pada Sub-bab 4.3 (`php artisan serve`, `npm run dev`, Uvicorn). Server pengembangan Vite biasanya lebih lambat daripada hasil `npm run build`. Disarankan mengukur ulang satu emiten setelah `npm run build` (hentikan `npm run dev`) dan menuliskannya sebagai kondisi kedua.
- Lakukan satu pemuatan percobaan yang tidak dihitung, karena pemuatan pertama setelah server menyala biasanya lebih lambat. Tulis bahwa percobaan itu dibuang.
- Tentukan satu aturan cache dan terapkan konsisten. Panduan ini memakai kondisi dingin: jalankan `php artisan cache:clear` sebelum setiap ulangan, sehingga proyeksi harus diambil dari layanan model.
- Jangan menyesuaikan jumlah ulangan agar hasilnya lolos. Bila satu ulangan jauh berbeda, tetap catat ketiganya dan jelaskan.

### P-01 · Waktu muat halaman dashboard

**Cara ukur (Tabel 3.8):** DevTools dan Lighthouse; waktu hingga grafik utama tampil. **Kriteria:** kurang dari 5 detik.

1. Buka DevTools, tab Performance, lalu centang Screenshots.
2. Jalankan `php artisan cache:clear`.
3. Buka `/dashboard/BBCA`, lalu klik ikon Start profiling and reload page (panah melingkar). DevTools merekam pemuatan dan berhenti otomatis. Nama tombol bisa berbeda antarversi Chrome; yang dicari adalah rekam sambil muat ulang.
4. Pada deretan tangkapan layar (filmstrip) di bagian atas, geser kursor ke frame pertama yang memperlihatkan garis harga pada grafik utama sudah tergambar. Baca waktunya pada penggaris waktu dalam milidetik; 0 ms adalah awal pemuatan.
5. Pada rekaman yang sama catat dua waktu lagi: frame pertama berisi skeleton dan frame pertama berisi garis proyeksi hijau putus-putus. Dua waktu ini dipakai pada P-02.
6. Ulangi tiga kali per emiten untuk `/dashboard/BBCA`, `/dashboard/BBRI`, `/dashboard/BMRI`, dan `/dashboard/BBNI`. Simpan tangkapan layar satu rekaman per emiten sebagai bukti.

Pembacaan dari filmstrip memiliki ketelitian sekitar satu frame, cukup untuk membandingkan dengan ambang 5 detik. Tulis hal itu di laporan.

| Emiten | Ulangan | t skeleton (ms) | t grafik utama (ms) | t proyeksi (ms) |
| --- | --- | --- | --- | --- |
| BBCA | 1 | 379 | 1.660 | 2.409 |
| BBCA | 2 | 359 | 2.023 | 2.748 |
| BBCA | 3 | 361 | 1.646 | 2.375 |
| BBCA | rata-rata | 366 | 1.776 | 2.511 |
| BBRI | 1 | 352 | 1.618 | 2.346 |
| BBRI | 2 | 363 | 1.687 | 2.382 |
| BBRI | 3 | 433 | 1.672 | 2.417 |
| BBRI | rata-rata | 383 | 1.659 | 2.382 |
| BMRI | 1 | 400 | 1.697 | 2.457 |
| BMRI | 2 | 355 | 1.619 | 2.321 |
| BMRI | 3 | 353 | 1.613 | 2.325 |
| BMRI | rata-rata | 369 | 1.643 | 2.368 |
| BBNI | 1 | 453 | 1.702 | 2.677 |
| BBNI | 2 | 377 | 1.695 | 2.687 |
| BBNI | 3 | 366 | 1.732 | 2.758 |
| BBNI | rata-rata | 399 | 1.710 | 2.707 |

Rata-rata = (ulangan 1 + ulangan 2 + ulangan 3) / 3. Ubah ke detik dengan membagi 1.000.

**Status:** Sesuai bila rata-rata t grafik utama kurang dari 5.000 ms untuk keempat emiten. Sebagian bila sebagian emiten di bawah batas dan sebagian di atasnya. Tidak sesuai bila keempatnya di atas batas. Tulis emiten dan angka yang melewati batas; jangan ditutupi dengan emiten lain. Ukur pula dengan Lighthouse (P-05) sebagai pembanding.

### P-02 · Urutan pemuatan dua tahap

**Cara ukur:** DevTools Performance; waktu skeleton tampil, grafik utama tampil, dan proyeksi muncul. **Kriteria:** skeleton tampil sebelum data; grafik utama tidak menunggu proyeksi.

Data P-02 sudah ada pada tabel P-01. Periksa tiga hal untuk setiap ulangan:

1. t skeleton lebih kecil daripada t grafik utama.
2. t grafik utama lebih kecil daripada t proyeksi. Bila keduanya sama, grafik kemungkinan menunggu proyeksi.
3. Pada tab Network (filter Fetch/XHR), permintaan Livewire yang memanggil `loadForecast` dimulai setelah grafik utama tergambar. Klik permintaannya dan lihat nama metode pada tab Payload.

Tambahkan satu rekaman kondisi hangat untuk BBCA (muat ulang tanpa `cache:clear`, dalam 10 menit setelah pemuatan sebelumnya) dan catat bahwa proyeksi tiba lebih cepat. Perbandingan ini menunjukkan peran cache 10 menit.

**Status:** Sesuai bila ketiga pemeriksaan terpenuhi pada seluruh ulangan.

### P-03 · Permintaan layanan model

**Cara ukur:** DevTools Network; jumlah permintaan ke `loadForecast` saat slider digeser. **Kriteria:** tidak ada permintaan baru ke layanan model saat slider digeser.

Slider menyalurkan perubahan ke komponen Livewire dengan jeda 250 ms, jadi permintaan Livewire ke Laravel boleh muncul. Yang diperiksa adalah apakah layanan model dipanggil. Hitung dari dua sisi.

1. Muat `/dashboard/BBCA` hingga proyeksi tampil, lalu kerjakan langkah berikut dalam 10 menit agar cache proyeksi masih berlaku.
2. Pada tab Network, filter Fetch/XHR, klik Clear. Jangan aktifkan Preserve log. Perhatikan jendela terminal Uvicorn dan catat baris terakhir pada log-nya.
3. Geser slider perlahan dari 1 ke 20. Alternatifnya, fokuskan slider dan tekan panah kanan 19 kali.
4. Hitung baris baru pada Network. Klik setiap baris, buka tab Payload, dan catat nama metode yang dipanggil. Hitung berapa yang memanggil `loadForecast`.
5. Lihat log Uvicorn. Uvicorn secara bawaan mencatat setiap permintaan HTTP beserta path-nya. Hitung baris baru ke `/predict` sejak langkah 2.
6. Ulangi tiga kali.

| Percobaan | Permintaan baru di Network | Yang memanggil loadForecast | Baris baru /predict pada log Uvicorn |
| --- | --- | --- | --- |
| 1 | 19 | 0 | 0 |
| 2 | 19 | 0 | 0 |
| 3 | 19 | 0 | 0 |

**Status:** Sesuai bila kolom terakhir bernilai 0 pada ketiga percobaan. Bila ada permintaan Livewire selain loadForecast, itu bukan pelanggaran; tulis jumlahnya apa adanya. Bila ada panggilan ke `/predict`, status Tidak sesuai, dan tulis kondisinya (misalnya cache sudah lewat 10 menit).

### P-04 · Pergantian emiten

**Cara ukur:** DevTools Performance; waktu hingga skeleton aktif dan data baru tampil. **Kriteria:** skeleton aktif segera setelah pilihan.

1. Muat `/dashboard/BBCA` hingga proyeksi tampil. Pada tab Performance centang Screenshots, lalu klik Record (lingkaran), bukan tombol muat ulang.
2. Klik kartu BBNI, tunggu data BBNI termuat lengkap, lalu klik Stop.
3. Pada track Interactions atau Main, cari peristiwa Click dan catat waktunya (t klik).
4. Pada filmstrip, cari frame pertama berisi skeleton (t skeleton) dan frame pertama berisi data BBNI lengkap (t data baru).
5. Ulangi untuk tiga pergantian: BBCA ke BBNI, BBNI ke BBRI, BBRI ke BMRI.

Angka pada tabel berikut adalah rata-rata tiga ulangan per pergantian.

| Pergantian | t klik (ms) | t skeleton (ms) | Jeda skeleton (ms) | t data baru (ms) | Durasi total (ms) |
| --- | --- | --- | --- | --- | --- |
| BBCA ke BBNI | 1.911 | 2.031 | 120 | 3.688 | 1.777 |
| BBNI ke BBRI | 1.908 | 2.027 | 119 | 3.466 | 1.558 |
| BBRI ke BMRI | 1.910 | 2.026 | 117 | 3.455 | 1.546 |

Jeda skeleton = t skeleton − t klik. Durasi total = t data baru − t klik. Tabel 3.8 tidak memberi ambang angka untuk kata segera, jadi definisikan sendiri secara pengamatan dan tulis di laporan, misalnya skeleton sudah tampil pada frame pertama setelah klik. Jangan menentukan ambang setelah melihat angkanya.

**Status:** Sesuai bila skeleton aktif pada setiap pergantian menurut definisi yang Anda tulis.

### P-05 · FCP dan LCP

**Cara ukur:** Lighthouse, kategori Performance, pada halaman dashboard. **Kriteria:** dicatat sebagai data pendukung, tanpa ambang.

1. Di jendela Incognito yang sudah login, buka `/dashboard/BBCA`, lalu DevTools, tab Lighthouse.
2. Pilih mode Navigation, perangkat Desktop, dan hanya kategori Performance. Klik Analyze page load.
3. Dari laporan, catat First Contentful Paint (FCP) dan Largest Contentful Paint (LCP). Catat pula elemen LCP yang ditunjukkan pada bagian diagnostik.
4. Ulangi tiga kali per emiten dan hitung rata-ratanya. Simpan satu tangkapan laporan per emiten.
5. Bila Lighthouse malah menganalisis halaman login, sesi Anda hilang: login ulang dan hapus centang Clear storage.

| Emiten | Ulangan | FCP (s) | LCP (s) | Elemen LCP |
| --- | --- | --- | --- | --- |
| BBCA | 1 | 0,733 | 0,733 | paragraf pengantar halaman (p.mt-2) |
| BBCA | 2 | 0,740 | 0,740 | paragraf pengantar halaman (p.mt-2) |
| BBCA | 3 | 0,743 | 0,743 | paragraf pengantar halaman (p.mt-2) |
| BBCA | rata-rata | 0,739 | 0,739 | paragraf pengantar halaman (p.mt-2) |
| BBRI | 1 | 0,729 | 0,729 | paragraf pengantar halaman (p.mt-2) |
| BBRI | 2 | 0,747 | 0,747 | paragraf pengantar halaman (p.mt-2) |
| BBRI | 3 | 0,729 | 0,729 | paragraf pengantar halaman (p.mt-2) |
| BBRI | rata-rata | 0,735 | 0,735 | paragraf pengantar halaman (p.mt-2) |
| BMRI | 1 | 0,759 | 0,759 | paragraf pengantar halaman (p.mt-2) |
| BMRI | 2 | 0,736 | 0,736 | paragraf pengantar halaman (p.mt-2) |
| BMRI | 3 | 0,737 | 0,737 | paragraf pengantar halaman (p.mt-2) |
| BMRI | rata-rata | 0,744 | 0,744 | paragraf pengantar halaman (p.mt-2) |
| BBNI | 1 | 0,723 | 0,723 | paragraf pengantar halaman (p.mt-2) |
| BBNI | 2 | 0,750 | 0,750 | paragraf pengantar halaman (p.mt-2) |
| BBNI | 3 | 0,732 | 0,732 | paragraf pengantar halaman (p.mt-2) |
| BBNI | rata-rata | 0,735 | 0,735 | paragraf pengantar halaman (p.mt-2) |

Rata-rata = (ulangan 1 + ulangan 2 + ulangan 3) / 3, dalam detik.

Lighthouse memakai throttling simulasi secara bawaan, sehingga angkanya tidak sebanding langsung dengan hasil Performance pada P-01. LCP juga mengukur elemen terbesar yang tampil, yang belum tentu grafik utama. Tulis kedua catatan ini di laporan agar pembaca tidak mengira keduanya mengukur hal yang sama. Sebutkan juga versi Chrome yang dipakai.

**Status:** P-05 tidak punya ambang, jadi statusnya Sesuai bila FCP dan LCP berhasil dicatat dan dilaporkan. Angkanya dibahas sebagai data pendukung P-01.

## D. Memindahkan hasil ke laporan

Hasil pengujian muncul di lebih dari Tabel 4.8: ada 12 tempat pada laporan yang masih menyebut skenario belum diuji atau performa belum diukur, dan semuanya harus konsisten dengan hasil Anda. Rencana pengujian pada Tabel 3.7, 3.8, dan 3.9 tetap sebagai rencana dan tidak diubah; hasil hanya masuk ke Bab IV, Bab V, abstrak, dan Sub-bab 1.6.

### Tempat yang harus diperbarui

| Lokasi | Yang tertulis sekarang | Yang diperbarui |
| --- | --- | --- |
| Tabel 4.8 (UI-01 sampai UI-16 dan P-01 sampai P-05) | Kalimat belum diamati atau belum diukur, status Belum diuji dan Sebagian | Kolom Hasil Pengujian dan Status dari lembar catatan Anda |
| Sub-bab 4.5.1 | Bukti hanya 18 tangkapan layar; tiga status | Tanggal, perangkat, peramban, dan akun pelaksanaan; bila ada hasil Tidak sesuai, tambahkan statusnya (Sub-bab 3.5.1 sudah menyebut empat status) |
| Sub-bab 4.5.2, paragraf pembuka | Tiga Sesuai, empat Sebagian, sembilan Belum diuji, lima performa Belum diuji, 18,75% | Jumlah per status dan persentase Persamaan (8) yang baru |
| Sub-bab 4.5.2, paragraf UI-16 | Selisih Rp 1 diduga akibat pembulatan | Hasil pemeriksaan CSV pada UI-16 |
| Sub-bab 4.5.2, paragraf sebelum 4.5.3 | UI-04 dan P-01 sampai P-05 Belum diuji karena tangkapan layar statis | Ringkasan hasil P-01 sampai P-05 dan rujukan ke tabelnya |
| Tabel 4.11 dan paragraf sesudahnya | FR-05, FR-06, FR-07 dan NFR-01, NFR-02, NFR-03, NFR-05, NFR-06 berstatus Sebagian atau Belum tampak | Status dan teks Hasil Implementasi, dengan rujukan ke UI-09, UI-02 dan UI-03, UI-10, P-01, UI-14, UI-12, UI-11, UI-13; sesuaikan juga keterangan arti status |
| Sub-bab 4.5.3, paragraf tujuan | Tujuan kedua tercapai sebagian | Kesimpulan tujuan kedua menurut hasil P-01 dan P-02, apa pun hasilnya |
| Sub-bab 4.5.4 | Butir 1 (performa belum dilaksanakan), butir 2 (BBCA dan administrator saja), butir 5 (lingkungan lokal tanpa beban serentak) | Hapus atau tulis ulang butir yang sudah tidak berlaku; tambahkan temuan dan keterbatasan baru dari pengujian |
| Sub-bab 5.1, butir 2 dan paragraf penutup | Tiga Sesuai, empat Sebagian; waktu muat belum diukur | Hasil baru dan pernyataan tentang sasaran 5 detik |
| Sub-bab 5.2 dan Tabel 5.1 | Baris 1, 2, dan 5 berprioritas Tinggi atau Sedang karena belum diuji | Sesuaikan baris yang sudah dikerjakan; periksa juga Gambar 5.1 |
| Abstrak (Indonesia dan Inggris) | Skenario dinamis dan waktu muat belum dilaksanakan; tujuan kedua baru tercapai pada sisi penerapan | Kalimat hasil pengujian yang baru; pertahankan batas jumlah kata |
| Sub-bab 1.6, butir 6 | Skenario yang belum dilaksanakan ditandai belum diuji | Sesuaikan dengan keadaan akhir |

Tambahan pada Sub-bab 3.5.2 (prosedur, bukan hasil): satu paragraf tentang kondisi pengukuran, yaitu jendela Incognito, Disable cache, tanpa throttling, `cache:clear` sebelum tiap ulangan, dan satu pemuatan percobaan yang dibuang.

### Pola kalimat untuk Tabel 4.8

Pertahankan bukti lama yang masih benar, lalu ganti kalimat belum diamati dengan pengamatan. Kerangka berikut hanya pola; angka dan kata dalam kurung siku harus berasal dari catatan Anda.

- Sebelum: Keadaan awal widget tampak (BBCA, 42 hari; Gambar 4.5). Perubahan setelah klik belum diamati.
- Sesudah: Keadaan awal widget tampak (BBCA, 42 hari; Gambar 4.5). Setelah klik \[BBRI\] dan \[BBNI\], keterangan menjadi \[..\] dan lebar area \[..\] (Gambar L2.\[x\]).
- Untuk P-01: Rata-rata waktu hingga grafik utama tampil \[BBCA .. s, BBRI .. s, BMRI .. s, BBNI .. s\] dari tiga ulangan per emiten pada \[kondisi pengukuran\] (Tabel L2.\[x\]).

### Persentase kesesuaian pada Persamaan (8)

Kesesuaian (%) = skenario Sesuai / 16 × 100%. Setiap skenario bernilai 6,25%, dan skenario Sebagian tidak dihitung sebagai Sesuai (Sub-bab 3.5.3).

| Skenario Sesuai | 16 | 15 | 14 | 13 | 12 |
| --- | --- | --- | --- | --- | --- |
| Kesesuaian | 100% | 93,75% | 87,5% | 81,25% | 75% |

Indikator keberhasilan fungsional pada Tabel 3.9 adalah 100%. Bila hasil Anda di bawah itu, tulis bahwa indikator belum terpenuhi dan skenario mana yang menyebabkannya.

### Bukti dan tabel rinci

Tambahkan Lampiran 2 untuk bukti pelaksanaan: tangkapan layar (Gambar L2.1 dan seterusnya) dan tabel rinci performa dari bagian C (Tabel L2.1 dan seterusnya). Cara ini tidak menggeser nomor Tabel 4.10 dan 4.11 yang sudah ada. Bila Anda lebih suka menaruh tabel performa di badan Bab IV, nomor Tabel 4.10 dan 4.11 harus bergeser, begitu pula rujukannya dan Daftar Tabel. Perbarui Daftar Lampiran, Daftar Gambar, dan Daftar Isi setelah selesai.

### Mencari sisa kalimat lama

Setelah semua terisi, cari kata berikut dengan Ctrl + F pada seluruh dokumen, dan pastikan tidak ada yang masih menyatakan keadaan lama: `belum diuji`, `belum diukur`, `belum dilaksanakan`, `belum dilakukan`, `statis`, `18,75`, `tiga skenario`, `empat skenario`, `sembilan skenario`.

### Yang tidak boleh berubah

Tabel 3.3 dan Tabel 4.9 (nilai metrik), Tabel 4.10 (pembacaan piksel), dan rencana pada Tabel 3.7 sampai 3.9 bukan hasil pengujian dinamis, jadi tetap seperti sekarang.
