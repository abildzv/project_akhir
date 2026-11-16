@php
    use Illuminate\Support\Str;

    $namaJurusan = data_get($jurusan, 'nama_jurusan') ?? data_get($jurusan, 'nama') ?? 'Jurusan';
    $deskripsi   = data_get($jurusan, 'deskripsi')
        ?? 'Daftar tempat dan alamat PKL untuk jurusan ini.';

    $lower = Str::lower($namaJurusan);
    $icon = 'ti-school';
    foreach ([
        'perangkat lunak' => 'ti-code',
        'pemodelan'       => 'ti-3d-cube-sphere',
        'kuliner'         => 'ti-chef-hat',
        'akuntansi'       => 'ti-calculator',
        'konstruksi'      => 'ti-crane',
        'pengelasan'      => 'ti-flame',
        'pendingin'       => 'ti-snowflake',
    ] as $kata => $ikon) {
        if (Str::contains($lower, $kata)) { $icon = $ikon; break; }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1738">
    <title>Tempat PKL {{ $namaJurusan }} | PKL Online</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body>

<canvas id="particleCanvas" aria-hidden="true"></canvas>

<header class="navbar" id="navbar">
    <div class="navbar-container">
        <a href="{{ url('/home') }}" class="brand">
            <span class="brand-logo"><i class="ti ti-school"></i></span>
            <span class="brand-name">PKL<span>Online</span></span>
        </a>

        <button class="mobile-menu-toggle" id="mobileMenuToggle"
                type="button" aria-label="Buka navigasi" aria-expanded="false">
            <i class="ti ti-menu-2"></i>
        </button>

        <nav class="nav-menu" id="navMenu">
            <a href="{{ url('/home') }}#beranda" class="nav-link">Beranda</a>
            <a href="{{ url('/home') }}#tentang" class="nav-link">Tentang</a>
            <a href="{{ url('/home') }}#perusahaan" class="nav-link active">Perusahaan</a>
            <a href="{{ url('/home') }}#fitur" class="nav-link">Fitur</a>
            <a href="{{ url('/home') }}#faq" class="nav-link">FAQ</a>

            <a href="{{ url('/login') }}" class="nav-login">
                <i class="ti ti-login-2"></i> Login
            </a>
        </nav>
    </div>
</header>

<main>
    <section class="company-page section-container">

        <a href="{{ url('/home') }}#perusahaan" class="company-back">
            <i class="ti ti-arrow-left"></i> Kembali ke daftar jurusan
        </a>

        <div class="company-header">
            <span class="company-header-icon"><i class="ti {{ $icon }}"></i></span>
            <div>
                <span class="section-eyebrow"><span></span>DATA TEMPAT DAN ALAMAT PKL</span>
                <h1>{{ $namaJurusan }}</h1>
                <p>{{ $deskripsi }}</p>
            </div>
        </div>

        <div class="company-toolbar">
            <label class="company-search">
                <i class="ti ti-search"></i>
                <input type="search" id="companySearch" placeholder="Cari tempat atau alamat..." autocomplete="off">
            </label>
            <span class="company-count">
                <strong id="companyCount">{{ count($perusahaan) }}</strong> tempat PKL
            </span>
        </div>

        @if (count($perusahaan) > 0)
            <div class="company-table-wrap">
                <table class="company-table" id="companyTable">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-tempat">Tempat</th>
                            <th class="col-alamat">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perusahaan as $p)
                            @php
                                $nama   = data_get($p, 'nama_perusahaan') ?? data_get($p, 'nama') ?? '-';
                                $alamat = data_get($p, 'alamat') ?? '-';
                            @endphp
                            <tr data-search="{{ Str::lower($nama.' '.$alamat) }}">
                                <td class="col-no">{{ $loop->iteration }}</td>
                                <td class="col-tempat">{{ $nama }}</td>
                                <td class="col-alamat">{{ $alamat }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="company-empty">
                <i class="ti ti-building-off"></i>
                <strong>Belum ada data</strong>
                <span>Tempat PKL untuk jurusan ini belum tersedia.</span>
            </div>
        @endif

        <div class="company-empty" id="companyEmpty" hidden>
            <i class="ti ti-building-off"></i>
            <strong>Tempat tidak ditemukan</strong>
            <span>Coba kata kunci lain.</span>
        </div>

    </section>
</main>

<footer class="footer">
    <div class="section-container">
        <div class="footer-bottom">
            <span>© {{ date('Y') }} PKL Online. Semua hak dilindungi.</span>
            <a href="#navbar">Kembali ke atas <i class="ti ti-arrow-up"></i></a>
        </div>
    </div>
</footer>

<script src="{{ asset('js/home.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('companySearch');
    const rows  = document.querySelectorAll('#companyTable tbody tr');
    const count = document.getElementById('companyCount');
    const empty = document.getElementById('companyEmpty');

    if (!input || !rows.length) return;

    input.addEventListener('input', function () {
        const q = input.value.trim().toLowerCase();
        let shown = 0;

        rows.forEach(row => {
            const match = row.dataset.search.includes(q);
            row.hidden = !match;
            if (match) shown++;
        });

        // nomor urut ikut menyesuaikan hasil pencarian
        let n = 1;
        rows.forEach(row => {
            if (!row.hidden) row.querySelector('.col-no').textContent = n++;
        });

        count.textContent = shown;
        empty.hidden = shown !== 0;
    });
});
</script>

</body>
</html>