
const API_URL = '/Lab10web_00P/intergrasi_oop/api/artikel.php';

// Mengambil dan menampilkan artikel
async function loadArtikel() {

    const container = document.getElementById('daftar-artikel');

    container.textContent = 'Memuat data...';

    try {

        const response = await fetch(API_URL);

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {

            const item = document.createElement('article');

            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;

            const kategori = document.createElement('p');
            kategori.textContent = 'Kategori: ' + artikel.kategori;

            const status = document.createElement('p');
            status.textContent = 'Status: ' + artikel.status;

            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            item.append(judul, kategori, status, isi);

            container.appendChild(item);

        });

    } catch (error) {

        container.textContent = 'Gagal memuat data: ' + error.message;

        console.error(error);

    }
}


// Mengirim artikel menggunakan POST
const form = document.getElementById('form-artikel');

form.addEventListener('submit', async function(event) {

    event.preventDefault();

    const pesan = document.getElementById('pesan-api');

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        kategori: document.getElementById('kategori').value.trim(),
        status: document.getElementById('status').value,
        isi: document.getElementById('isi').value.trim()
    };

    pesan.textContent = 'Mengirim data...';

    try {

        const response = await fetch(API_URL, {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json'
            },

            body: JSON.stringify(payload)

        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal menyimpan artikel');
        }

        pesan.textContent = result.message;

        form.reset();

        await loadArtikel();

    } catch (error) {

        pesan.textContent = 'Gagal: ' + error.message;

        console.error(error);

    }

});


// Memuat artikel saat halaman dibuka
document.addEventListener('DOMContentLoaded', loadArtikel);
