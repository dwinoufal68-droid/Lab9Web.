<section class="hero">
    <div>
        <p class="eyebrow">SELAMAT DATANG</p>
        <h2>Aplikasi PHP Modular</h2>
        <p>Contoh aplikasi dengan template bersama, library function, routing aman, dan CRUD pengguna.</p>
        <a class="button" href="index.php?page=user/list">Kelola Data Pengguna</a>
    </div>
    <div class="hero-symbol"> { } </div>
</section>
<section class="card-grid">
    <article class="info-card"><span class="card-number">01</span><h3>Template</h3><p>Header dan footer digunakan bersama oleh seluruh halaman.</p></article>
    <article class="info-card"><span class="card-number">02</span><h3>Function</h3><p>Helper untuk format Rupiah, validasi email, dan ringkasan teks.</p></article>
    <article class="info-card"><span class="card-number">03</span><h3>Routing</h3><p>Halaman dipilih melalui whitelist parameter URL.</p></article>
    <article class="info-card"><span class="card-number">04</span><h3>CRUD</h3><p>Tambah, tampil, ubah, dan hapus data pengguna melalui database.</p></article>
</section>
<div class="content-card">
    <h3>Contoh penggunaan function</h3>
    <p>Harga contoh: <strong><?= e(formatRupiah(150000)) ?></strong></p>
    <p>Diskon 10% dari Rp 150.000: <strong><?= e(formatRupiah(hitungDiskon(150000))) ?></strong></p>
    <p>Status validasi email <strong>contoh@email.com</strong>: <strong><?= validasiEmail('contoh@email.com') ? 'Valid' : 'Tidak valid' ?></strong></p>
</div>
