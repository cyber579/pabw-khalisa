const API_URL = 'api/mahasiswa.php';

const tokenInput = document.getElementById('token');
const pesan = document.getElementById('pesan');
const daftar = document.getElementById('daftarMahasiswa');

// Mengirim request ke API
async function requestAPI(method, url = API_URL, data = null) {

    const headers = {
        'Authorization': 'Bearer ' + tokenInput.value
    };

    const options = {
        method: method,
        headers: headers
    };

    if (data !== null) {
        headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || 'Request gagal.');
    }

    return result;
}

// Menampilkan pesan
function tampilPesan(teks, berhasil = true) {
    pesan.textContent = teks;
    pesan.style.color = berhasil ? 'green' : 'red';
}

// Mengambil dan menampilkan semua mahasiswa
async function ambilData() {

    try {
        const result = await requestAPI('GET');

        daftar.replaceChildren();

        result.data.forEach(mhs => {

            const tr = document.createElement('tr');

            [mhs.id, mhs.nama, mhs.nim, mhs.email].forEach(nilai => {
                const td = document.createElement('td');
                td.textContent = nilai;
                tr.appendChild(td);
            });

            const aksi = document.createElement('td');

            const tombolEdit = document.createElement('button');
            tombolEdit.textContent = 'Ubah';
            tombolEdit.className = 'edit';
            tombolEdit.addEventListener('click', () => isiForm(mhs));

            const tombolHapus = document.createElement('button');
            tombolHapus.textContent = 'Hapus';
            tombolHapus.className = 'delete';
            tombolHapus.addEventListener('click', () => hapusData(mhs.id));

            aksi.append(tombolEdit, tombolHapus);
            tr.appendChild(aksi);

            daftar.appendChild(tr);
        });

        tampilPesan('Data mahasiswa berhasil dimuat.');

    } catch (error) {
        tampilPesan(error.message, false);
    }
}

// Mengisi form untuk proses PUT
function isiForm(mhs) {

    document.getElementById('id').value = mhs.id;
    document.getElementById('nama').value = mhs.nama;
    document.getElementById('nim').value = mhs.nim;
    document.getElementById('email').value = mhs.email;

    tampilPesan('Data mahasiswa siap diubah.');
}

// Menambah atau mengubah mahasiswa
async function simpanData() {

    const id = document.getElementById('id').value;

    const data = {
        nama: document.getElementById('nama').value,
        nim: document.getElementById('nim').value,
        email: document.getElementById('email').value
    };

    const method = id ? 'PUT' : 'POST';
    const url = id ? `${API_URL}?id=${encodeURIComponent(id)}` : API_URL;

    try {
        const result = await requestAPI(method, url, data);

        tampilPesan(result.message);
        resetForm();
        await ambilData();

    } catch (error) {
        tampilPesan(error.message, false);
    }
}

// Menghapus mahasiswa
async function hapusData(id) {

    if (!confirm('Yakin ingin menghapus mahasiswa ini?')) {
        return;
    }

    try {
        const result = await requestAPI(
            'DELETE',
            `${API_URL}?id=${encodeURIComponent(id)}`
        );

        tampilPesan(result.message);
        await ambilData();

    } catch (error) {
        tampilPesan(error.message, false);
    }
}

// Mengosongkan form
function resetForm() {

    document.getElementById('id').value = '';
    document.getElementById('nama').value = '';
    document.getElementById('nim').value = '';
    document.getElementById('email').value = '';
}


async function muatDataMood() {
    const token = document.getElementById('token').value.trim();
    const tbody = document.getElementById('daftarMood');

    try {
        const response = await fetch('api/mood.php', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(hasil.message || 'Gagal mengambil data mood.');
        }

        tbody.innerHTML = '';

        hasil.data.forEach(mood => {
            const tr = document.createElement('tr');

            [mood.mood_id, mood.mood_name, mood.mood_emoji, mood.description ?? '']
                .forEach(nilai => {
                    const td = document.createElement('td');
                    td.textContent = nilai;
                    tr.appendChild(td);
                });

            tbody.appendChild(tr);
        });

    } catch (error) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4"></td>
            </tr>
        `;
        tbody.querySelector('td').textContent = error.message;
    }
}

document.getElementById('btnMuatMood')
    .addEventListener('click', muatDataMood);
