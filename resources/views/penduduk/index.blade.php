<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- Header + Tambah + Logout -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Data Penduduk</h2>

        <div>
            <button class="btn btn-primary btn-sm me-2"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
                + Tambah Data
            </button>

            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Pekerjaan</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody id="data-penduduk">
                    <tr>
                        <td colspan="6" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH DATA -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Penduduk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-2">
                    <label>Nama</label>
                    <input type="text" id="nama" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Jenis Kelamin</label>
                    <select id="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option>Laki-laki</option>
                        <option>Perempuan</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label>Pekerjaan</label>
                    <input type="text" id="pekerjaan" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Alamat</label>
                    <textarea id="alamat" class="form-control"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" onclick="tambahPenduduk()">Simpan</button>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    loadData();
});

// READ
function loadData() {
    fetch('{{ url("/api/penduduk") }}')
        .then(res => res.json())
        .then(data => {
            let rows = '';
            data.forEach((p, i) => {
                rows += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${p.nama}</td>
                        <td>${p.jenis_kelamin}</td>
                        <td>${p.pekerjaan}</td>
                        <td>${p.alamat}</td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                onclick="editPenduduk(${p.id})">
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm"
                                onclick="hapusPenduduk(${p.id})">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });
            document.getElementById('data-penduduk').innerHTML = rows;
        });
}

// CREATE
function tambahPenduduk() {
    const nama = document.getElementById('nama').value;
    const jk = document.getElementById('jenis_kelamin').value;
    const pekerjaan = document.getElementById('pekerjaan').value;
    const alamat = document.getElementById('alamat').value;

    if (!nama || !jk || !pekerjaan || !alamat) {
        alert('Semua field wajib diisi');
        return;
    }

    fetch('/api/penduduk', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            nama,
            jenis_kelamin: jk,
            pekerjaan,
            alamat
        })
    })
    .then(res => {
        if (res.ok) {
            alert('Data berhasil ditambahkan');
            document.querySelector('#modalTambah .btn-close').click();
            loadData();
        } else {
            alert('Gagal menambahkan data');
        }
    });
}

// DELETE
function hapusPenduduk(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;

    fetch(`/api/penduduk/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => {
        if (res.ok) {
            alert('Data berhasil dihapus');
            loadData();
        } else {
            alert('Gagal menghapus data');
        }
    });
}

// UPDATE
function editPenduduk(id) {
    const nama = prompt('Nama:');
    const jk = prompt('Jenis Kelamin:');
    const pekerjaan = prompt('Pekerjaan:');
    const alamat = prompt('Alamat:');

    if (!nama) return;

    fetch(`/api/penduduk/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            nama,
            jenis_kelamin: jk,
            pekerjaan,
            alamat
        })
    })
    .then(res => {
        if (res.ok) {
            alert('Data berhasil diupdate');
            loadData();
        } else {
            alert('Gagal update data');
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
