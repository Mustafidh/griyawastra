<main>
    <div style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; border-radius: 15px;">
        <div class="mt-5 mb-5 p-5 bg-white rounded shadow-sm" style="width: 100%; max-width: 600px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
            <h2 class="form-title mt-2 text-center" style="font-weight: bold; font-size: 1.5rem;">Profil Pengguna</h2>

            <form action="<?= site_url('profil') ?>" method="post">
    <!-- Nama Pengguna -->
              <div class="mb-3">
                  <label for="username" class="form-label" style="font-weight: 500;">Nama Pengguna</label>
                  <input type="text" class="form-control" id="username" name="username" value="<?= set_value('username', $username); ?>" placeholder="Masukkan Nama Pengguna" style="border-radius: 5px; border: 1px solid #ddd;">
                  <?= form_error('username', '<div class="text-danger">', '</div>'); ?>
              </div>

              <!-- Email -->
              <div class="mb-3">
                  <label for="email" class="form-label" style="font-weight: 500;">Email</label>
                  <input type="email" class="form-control" id="email" name="email" value="<?= set_value('email', $email); ?>" placeholder="Masukkan Email" style="border-radius: 5px; border: 1px solid #ddd;">
                  <?= form_error('email', '<div class="text-danger">', '</div>'); ?>
              </div>

              <div class="mb-3">
                  <label for="password" class="form-label" style="font-weight: 500;">Password</label>
                  <input type="password" class="form-control" id="password" name="password" value="" placeholder="Ubah Password" style="border-radius: 5px; border: 1px solid #ddd;">
              </div>


              <!-- Alamat -->
              <div class="mb-3">
                  <label for="address" class="form-label" style="font-weight: 500;">Alamat</label>
                  <input type="text" class="form-control" id="address" name="address" value="<?= set_value('address', $alamat); ?>" placeholder="Masukkan Alamat Lengkap" style="border-radius: 5px; border: 1px solid #ddd;">
                  <?= form_error('address', '<div class="text-danger">', '</div>'); ?>
              </div>

              <!-- No. Telepon -->
              <div class="mb-3">
                  <label for="phone" class="form-label" style="font-weight: 500;">No. Telepon</label>
                  <input type="text" class="form-control" id="phone" name="phone" value="<?= set_value('phone', $phone); ?>" placeholder="Masukkan No. Telepon" style="border-radius: 5px; border: 1px solid #ddd;">
                  <?= form_error('phone', '<div class="text-danger">', '</div>'); ?>
              </div>

              <!-- No. KTP -->
              <div class="mb-3">
                  <label for="ktp" class="form-label" style="font-weight: 500;">No. KTP</label>
                  <input type="text" class="form-control" id="ktp" name="ktp" value="<?= set_value('ktp', $ktp); ?>" placeholder="Masukkan No. KTP" style="border-radius: 5px; border: 1px solid #ddd;">
                  <?= form_error('ktp', '<div class="text-danger">', '</div>'); ?>
              </div>
            <!-- 1. Dropdown Provinsi (Value = ID Provinsi, data-nama = Nama Provinsi) -->
            <div class="mb-3">
                <label for="province" class="form-label" style="font-weight: 500;">Provinsi</label>
                <select id="province" name="province" class="form-select" style="border-radius: 5px; border: 1px solid #ddd;">
                    <option value="">-- Pilih Provinsi --</option>
                    <?php if (!empty($provinsi)): ?>
                        <?php foreach ($provinsi as $p): ?>
                            <?php $selected = ($p['id'] == $kode_provinsi) ? 'selected' : ''; ?>
                            <option value="<?= $p['id']; ?>" data-nama="<?= $p['name']; ?>" <?= $selected; ?>>
                                <?= $p['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <?= form_error('province', '<div class="text-danger">', '</div>'); ?>
            </div>

            <!-- 2. Dropdown Kabupaten/Kota -->
            <div class="mb-3">
                <label for="city" class="form-label" style="font-weight: 500;">Kabupaten/Kota</label>
                <select id="city" name="city" class="form-select" style="border-radius: 5px; border: 1px solid #ddd;">
                    <?php if (!empty($kode_kab_kota)): ?>
                        <option value="<?= $kode_kab_kota; ?>" selected><?= $nama_kab_pengguna; ?></option>
                    <?php else: ?>
                        <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                    <?php endif; ?>
                </select>
                <?= form_error('city', '<div class="text-danger">', '</div>'); ?>
            </div>

            <!-- Input Hidden untuk menyimpan Nama Provinsi & Nama Kabupaten -->
            <input type="hidden" name="nama_prov_hidden" id="nama_prov_hidden" value="<?= $nama_provinsi; ?>">
            <input type="hidden" name="nama_kab_hidden" id="nama_kab_hidden" value="<?= $nama_kab_pengguna; ?>">

            <!-- Tombol Simpan -->
            <div class="text-center mt-4">
                <button type="submit" class="btn w-100" style="background-color: #187444; color: #fff; padding: 0.75rem; font-size: 1rem; font-weight: bold; text-transform: uppercase; text-decoration: none; transition: all 0.3s ease-in-out; border-radius: 5px; border: 2px solid #0f8045;">
                    Simpan
                </button>
            </div>
            </form>

            </div>
    </div>
</main>

<!-- Script Fetch API Bawaan Browser (Tanpa perlu jQuery) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const provinceSelect = document.getElementById('province');
    const citySelect     = document.getElementById('city');
    const namaProvHidden = document.getElementById('nama_prov_hidden');
    const namaKabHidden  = document.getElementById('nama_kab_hidden');

    // Saat Provinsi dipilih/diubah
    provinceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const kodeProvinsi   = this.value;
        const namaProvinsi   = selectedOption.getAttribute('data-nama') || '';

        // Simpan nama provinsi ke input hidden
        namaProvHidden.value = namaProvinsi;
        // Reset nama kabupaten lama
        namaKabHidden.value  = '';

        if (kodeProvinsi !== '') {
            citySelect.innerHTML = '<option value="">Memuat data kota...</option>';

            const url = "<?= site_url('profil/get_kota'); ?>?nama_provinsi=" + encodeURIComponent(namaProvinsi);

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('HTTP Status ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    let html = '<option value="">-- Pilih Kabupaten/Kota --</option>';
                    data.forEach(item => {
                        html += `<option value="${item.id}" data-nama="${item.name}">${item.name}</option>`;
                    });
                    citySelect.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    citySelect.innerHTML = '<option value="">Gagal memuat data kota</option>';
                    alert('Gagal mengambil data kota dari server (' + error.message + ')');
                });
        } else {
            citySelect.innerHTML = '<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>';
        }
    });

    // Saat Kabupaten dipilih, simpan nama kabupaten ke input hidden
    citySelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        namaKabHidden.value  = selectedOption.getAttribute('data-nama') || '';
    });
});
</script>
