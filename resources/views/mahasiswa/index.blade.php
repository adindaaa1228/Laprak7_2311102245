@extends('layouts.app')

@section('title', 'Data Mahasiswa — Praktikum Laravel')

@section('content')
<div class="container">

    {{-- ───── HEADER ───── --}}
    <header>
        <div class="badge">Tugas Praktikum</div>
        <h1>Data Mahasiswa</h1>
        <p>Klik tombol di bawah untuk memuat data mahasiswa menggunakan AJAX tanpa reload halaman.</p>

        {{-- ── TOMBOL TAMPILKAN DATA ── --}}
        <button class="btn-fetch" id="btnTampilkan" onclick="tampilkanData()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
            Tampilkan Data
        </button>
    </header>

    {{-- ───── AREA HASIL DATA ───── --}}
    <div id="result-area">
        {{-- Data akan muncul di sini setelah tombol diklik --}}
    </div>

</div>
@endsection

@push('scripts')
<script>
    // ── CSRF Token untuk semua request AJAX ──
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // ── URL endpoint dari Laravel Route ──
    const ENDPOINT = "{{ route('mahasiswa.data') }}";

    /**
     * Fungsi utama: ambil data mahasiswa via AJAX (Fetch API)
     * dipanggil saat tombol "Tampilkan Data" diklik
     */
    async function tampilkanData() {
        const area   = document.getElementById('result-area');
        const tombol = document.getElementById('btnTampilkan');

        // Nonaktifkan tombol saat loading
        tombol.disabled = true;
        tombol.innerHTML = `
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                 style="animation:spin .7s linear infinite">
                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
            </svg>
            Memuat Data...
        `;

        // Tampilkan animasi loading
        area.innerHTML = `
            <div class="loading">
                <div class="spinner"></div>
                <span>Mengambil data dari server...</span>
            </div>
        `;

        try {
            // ── AJAX REQUEST menggunakan Fetch API ──
            const response = await fetch(ENDPOINT, {
                method: 'GET',
                headers: {
                    'Accept':           'application/json',
                    'X-CSRF-TOKEN':     CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest',   // tanda bahwa ini AJAX
                }
            });

            // Cek apakah response HTTP berhasil
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            // Parse JSON dari response
            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message || 'Gagal mengambil data.');
            }

            // ── Render tabel dari data yang diterima ──
            renderTabel(result.data, result.total);

        } catch (error) {
            // Tampilkan pesan error
            area.innerHTML = `
                <div class="error-box">
                    <strong>⚠ Terjadi Kesalahan</strong><br>
                    <small style="margin-top:.4rem;display:block">${error.message}</small>
                </div>
            `;
        } finally {
            // Kembalikan tombol ke kondisi normal
            tombol.disabled = false;
            tombol.innerHTML = `
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
                Muat Ulang Data
            `;
        }
    }

    /**
     * Render data mahasiswa ke dalam tabel HTML
     * @param {Array}  data  - array objek mahasiswa dari JSON
     * @param {number} total - jumlah data
     */
    function renderTabel(data, total) {
        const area = document.getElementById('result-area');

        // ── Baris tabel untuk setiap mahasiswa ──
        const rows = data.map((mhs, i) => {
            const inisial = getInisial(mhs.nama);
            return `
            <tr style="animation: fadeUp .35s ease ${i * 0.06}s both">
                <td data-label="Nama">
                    <div class="cell-nama">
                        <div class="avatar">${inisial}</div>
                        <div>
                            <div class="nama-text">${escHtml(mhs.nama)}</div>
                            <div class="email-text">${escHtml(mhs.email ?? '')}</div>
                        </div>
                    </div>
                </td>
                <td data-label="NIM">
                    <span class="nim-chip">${escHtml(mhs.nim)}</span>
                </td>
                <td data-label="Kelas">
                    <span class="kelas-badge">${escHtml(mhs.kelas)}</span>
                </td>
                <td data-label="Program Studi">
                    <span class="prodi-text">${escHtml(mhs.prodi)}</span>
                </td>
                <td data-label="Angkatan">
                    ${escHtml(mhs.angkatan ?? '-')}
                </td>
            </tr>`;
        }).join('');

        // ── Inject HTML ke area hasil ──
        area.innerHTML = `
            <div class="stats-bar">
                <div class="stat">Total Mahasiswa: <span>${total}</span></div>
                <div class="tag">✓ AJAX OK</div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        `;
    }

    /** Ambil inisial 2 huruf dari nama */
    function getInisial(nama) {
        const parts = nama.trim().split(' ');
        if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
        return parts[0].substring(0, 2).toUpperCase();
    }

    /** Escape karakter HTML untuk keamanan (XSS prevention) */
    function escHtml(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(String(str)));
        return div.innerHTML;
    }
</script>
@endpush
