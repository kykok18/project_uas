<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-water"></i> Siaga Banjir</h5>
                <p>Sistem pelaporan cepat untuk daerah terdampak banjir bekerja sama dengan BPBD Kota.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Kontak Darurat</h5>
                <p><i class="fas fa-phone"></i> Call Center: 112</p>
                <p><i class="fab fa-whatsapp"></i> WhatsApp: 0812-3456-7890</p>
                <p><i class="fas fa-envelope"></i> Email: bpbd@kotax.go.id</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Alamat Kantor</h5>
                <p>Kantor BPBD Kota<br>Jl. Sudirman No. 123<br>Kota Contoh, 12345</p>
            </div>
        </div>
        <hr class="bg-light">
        <div class="text-center">
            <p>&copy; <?= date('Y') ?> - Sistem Informasi Pelaporan Banjir | BPBD Kota</p>
            <p class="small">Dibangun untuk membantu masyarakat dalam pelaporan bencana banjir</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($extra_js)): ?>
    <?= $extra_js ?>
<?php endif; ?>
</body>

</html>