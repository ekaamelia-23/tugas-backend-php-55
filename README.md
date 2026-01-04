1. Front-End vs Back-End (Analogi Restoran)
   jawaban:
   Front-End: Ibarat Buku Menu dan Pelayan. Bagian yang kamu lihat, sentuh, dan berinteraksi dengannya. Tugasnya adalah memberikan tampilan yang cantik dan menerima pesananmu.

   Back-End: Ibarat Dapur dan Koki. Bagian tersembunyi yang mengolah pesanan. Tugasnya menjalankan logika (memasak), mengambil bahan (database), dan memastikan hasilnya sesuai sebelum disajikan.

2. Bedanya GET vs POST
   jawaban:
   GET: Mengirim data lewat URL. Seperti kartu pos, pesannya terlihat oleh siapa saja. Bagus untuk pencarian (search) atau navigasi.

   POST: Mengirim data di "dalam paket" (body). Seperti surat di dalam amplop tertutup, datanya tidak terlihat di alamat browser.

   Kapan pakai POST? Wajib digunakan saat mengirim data sensitif (seperti password), data yang panjang, atau saat ingin menyimpan sesuatu ke database.

3. Mengapa Harus Validasi di Back-End?
   jawaban:
   Validasi Front-End (browser) itu seperti pagar tanaman: cantik tapi mudah dilompati oleh orang yang niat (dengan mematikan JavaScript atau edit kode lewat Inspect Element).

   Validasi Back-End itu seperti satpam di depan pintu: dia adalah penjaga asli yang tidak bisa disuap atau dilewati. Kita butuh validasi ini karena:

   Keamanan: Menjamin data tidak merusak sistem (mencegah hacking).

   Kepastian: Menjamin data yang masuk ke database benar-benar sesuai aturan, tidak peduli dari mana data itu dikirim.


