<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- PENTING: MIDTRANS SNAP.JS SCRIPT -->
<!-- Pastikan Client Key dan URL Endpoint sesuai dengan isProduction di Controller! -->
<!-- Default menggunakan mode Sandbox (pengujian) -->
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="Mid-client-P6Y3gXXUhZEWFMJ4" async>
</script>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h3 class="mb-3">Checkout Pesanan</h3>
            <p class="text-muted">Total belanja Anda:
                <strong class="text-primary">Rp <?= number_format($total ?? 0, 0, ',', '.') ?></strong>
            </p>

            <!-- CUSTOM ALERT CONTAINER (untuk pesan sukses/gagal non-Midtrans) -->
            <div id="statusAlert" class="alert d-none" role="alert"></div>

            <form method="post" id="checkoutForm">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat Pengiriman</label>
                    <textarea name="address" id="address" class="form-control" rows="3" required
                        placeholder="Masukkan alamat lengkap Anda..."></textarea>
                    <div id="addressError" class="text-danger small mt-1"></div>
                </div>

                <div class="mb-3">
                    <label for="paymentMethod" class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" id="paymentMethod" class="form-select">
                        <option value="Midtrans" selected>Midtrans (Kartu, E-Wallet, VA Bank)</option>
                        <!-- <option value="Transfer Bank">Transfer Bank Manual</option> -->
                        <option value="COD">COD (Bayar di Tempat)</option>
                    </select>
                </div>

                <button type="submit" id="processButton" class="btn btn-primary w-100">
                    <span id="buttonText">Proses Pesanan</span>
                    <!-- Spinner Bootstrap -->
                    <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status"
                        aria-hidden="true"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Ambil nilai token CSRF dan namanya dari input hidden CI4
const csrfTokenName = document.querySelector('input[name="<?= csrf_token() ?>"]').name;
let csrfHash = document.querySelector('input[name="<?= csrf_token() ?>"]').value;

// Inisialisasi DOM elements
const checkoutForm = document.getElementById('checkoutForm');
const processButton = document.getElementById('processButton');
const statusAlert = document.getElementById('statusAlert');
const buttonText = document.getElementById('buttonText');
const loadingSpinner = document.getElementById('loadingSpinner');
const addressInput = document.getElementById('address');
const addressError = document.getElementById('addressError');


// Fungsi untuk menampilkan status loading
function setLoading(isLoading) {
    if (isLoading) {
        processButton.setAttribute('disabled', 'true');
        loadingSpinner.classList.remove('d-none');
        buttonText.textContent = 'Memproses...';
    } else {
        processButton.removeAttribute('disabled');
        loadingSpinner.classList.add('d-none');
        buttonText.textContent = 'Proses Pesanan';
    }
}

// Fungsi untuk menampilkan pesan (menggantikan alert())
function displayAlert(message, type = 'danger') {
    statusAlert.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning');
    statusAlert.classList.add(`alert-${type}`);
    statusAlert.innerHTML = message;
}

// Fungsi untuk membersihkan semua alert
function clearAlerts() {
    statusAlert.classList.add('d-none');
    addressError.textContent = '';
}

// Fungsi utama saat form disubmit
checkoutForm.addEventListener('submit', function(event) {
    event.preventDefault(); // Mencegah form submit default
    clearAlerts();

    const paymentMethod = document.getElementById('paymentMethod').value;
    const address = addressInput.value.trim();

    // 1. Client-Side Validation
    if (address === '') {
        addressError.textContent = 'Alamat pengiriman wajib diisi.';
        displayAlert('Harap lengkapi Alamat Pengiriman.', 'warning');
        return;
    }

    setLoading(true);

    // Kumpulkan data form
    const formData = new FormData(checkoutForm);
    // Pastikan token CSRF selalu dikirim
    formData.set(csrfTokenName, csrfHash);

    // PENTING: Anda harus menyesuaikan URL ini jika route Anda berbeda
    const endpointURL = '<?= base_url('shop/checkout/process') ?>';

    if (paymentMethod === 'Midtrans') {

        // Lakukan AJAX POST ke controller untuk mendapatkan token
        fetch(endpointURL, {
                method: 'POST',
                body: formData,
            })
            .then(response => {
                // Jika Midtrans atau AuthFilter error, tangani responsnya
                if (!response.ok) {
                    return response.json().catch(() => {
                        throw new Error(
                            `Koneksi Gagal (Status: ${response.status}). Coba refresh halaman.`);
                    });
                }
                return response.json();
            })
            .then(data => {
                setLoading(false);

                // Update CSRF hash untuk permintaan berikutnya
                if (data.token) {
                    csrfHash = data.token;
                    document.querySelector('input[name="' + csrfTokenName + '"]').value = csrfHash;
                }

                if (data.status === 'success' && data.snapToken) {

                    // 2. Tampilkan Pop Up Midtrans Snap
                    window.snap.pay(data.snapToken, {
                        onSuccess: function(result) {
                            // Pembayaran berhasil diselesaikan
                            displayAlert("Pembayaran berhasil! Status: Settlement.", 'success');
                            window.location.href = '<?= base_url('orders/status') ?>/' + data
                                .order_id;
                        },
                        onPending: function(result) {
                            // Pembayaran pending (misal menunggu transfer VA)
                            displayAlert("Menunggu pembayaran! Status: Pending.", 'warning');
                            window.location.href = '<?= base_url('orders/status') ?>/' + data
                                .order_id;
                        },
                        onError: function(result) {
                            // Terjadi error di Midtrans/bank
                            displayAlert("Pembayaran gagal. Silakan coba metode lain.",
                                'danger');
                            // Tidak perlu redirect, biarkan user coba lagi
                        },
                        onClose: function() {
                            // User menutup pop-up Snap sebelum selesai
                            displayAlert(
                                'Anda menutup jendela pembayaran. Status pesanan Anda adalah Pending.',
                                'warning');
                            window.location.href = '<?= base_url('orders/status') ?>/' + data
                                .order_id;
                        }
                    });

                } else if (data.status === 'validation_error') {
                    // Tampilkan error validasi dari Controller
                    addressError.textContent = data.errors.address || '';
                    displayAlert('Gagal validasi data pesanan. Harap periksa form.', 'danger');
                } else {
                    // Error lain dari Controller (gagal database/Midtrans)
                    displayAlert('Gagal memproses Midtrans: ' + (data.message ||
                        'Token Midtrans tidak tersedia.'), 'danger');
                }
            })
            .catch(error => {
                // Menangani error koneksi murni (seperti 401/redirect dari filter)
                console.error('Fetch Error:', error);
                displayAlert('Terjadi kesalahan koneksi yang tidak terduga. ' + error.message, 'danger');
                setLoading(false);
            });

    } else {
        // Jika metode lain (COD/Transfer), submit form standar
        document.getElementById('checkoutForm').action = endpointURL;
        document.getElementById('checkoutForm').submit();
    }
});
</script>

<?= $this->endSection() ?>