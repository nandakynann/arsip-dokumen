// Enhancement kecil: beri konfirmasi untuk tombol hapus
// dan sorot nama file PDF yang dipilih.

// Memilih semua input file
document.querySelectorAll('input[type="file"]').forEach(input => {

    // Menambahkan event ketika file dipilih
    input.addEventListener('change', () => {

        const file = input.files?.[0];

        // Memeriksa ukuran file PDF
        if (file && file.size > 10 * 1024 * 1024) {

            alert('Ukuran PDF maksimal 10 MB.');

            // Mengosongkan input jika ukuran file terlalu besar
            input.value = '';

        }

    });

});