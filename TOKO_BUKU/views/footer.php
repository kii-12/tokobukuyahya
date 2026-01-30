</div> <footer class="bg-white border-top mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold text-primary mb-3">
                    <i class="bi bi-book-half me-2"></i>TOKO BUKU YAHYA
                </h5>
                <p class="text-muted small">
                    Toko Buku Yahya adalah destinasi literasi terpercaya di Pekanbaru. 
                    Kami menghadirkan koleksi buku fisik terlengkap dan alat tulis kantor 
                    berkualitas untuk mendukung kebutuhan pendidikan dan hobi Anda.
                </p>
                <div class="mt-3">
                    <h6 class="fw-bold small mb-2">Lokasi Kami:</h6>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                        Jl. Letjend. S.Parman No.37c, 28156, Pekanbaru, Riau.
                    </p>
                </div>
                <div class="d-flex gap-3 mt-3">
                    <a href="https://www.instagram.com/toko_yahya?igsh=MW4yazZlYjU5d24yYQ==" class="text-muted fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">Jelajahi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">Katalog Buku</a></li>
                    <li class="mb-2">Alat Tulis</a></li>
                    <li class="mb-2">Perlengkapan Seni</a></li>
                    <li class="mb-2">Tentang Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">Bantuan</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">Cara Pesan</a></li>
                    <li class="mb-2">Info Pengiriman</a></li>
                    <li class="mb-2">Syarat & Ketentuan</a></li>
                    <li class="mb-2">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="fw-bold mb-3">Hubungi Kami</h6>
                <p class="text-muted small mb-2">
                    <i class="bi bi-whatsapp me-2 text-success"></i> +62 812-7645-071
                </p>
                <p class="text-muted small mb-4">
                    <i class="bi bi-envelope-at me-2 text-primary"></i> kontak@tokobukuyahya.com
                </p>
                
                <h6 class="fw-bold mb-3">Metode Pembayaran</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border py-2 px-3 fw-normal">E-Wallet</span>
                    <span class="badge bg-light text-dark border py-2 px-3 fw-normal">Transfer Bank</span>
                </div>
            </div>
        </div>

        <hr class="my-4 text-muted opacity-25">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">
                    &copy; <?= date('Y') ?> <strong>Toko Buku Yahya Pekanbaru</strong>. Seluruh Hak Cipta Dilindungi.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <span class="small text-muted">Menyediakan Literasi Berkualitas untuk Pekanbaru</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Otomatis menutup Alert Bootstrap setelah 3 detik
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 3000);
        });
    });
</script>

</body>
</html>