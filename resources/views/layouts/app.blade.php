<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Data Mahasiswa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0b0f1a;
            --surface:   #131929;
            --card:      #1a2236;
            --border:    #253047;
            --accent:    #3b82f6;
            --accent2:   #06b6d4;
            --success:   #10b981;
            --text:      #e2e8f0;
            --muted:     #64748b;
            --highlight: #f8fafc;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NOISE OVERLAY ── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0;
        }

        /* ── GLOW BLOBS ── */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
        }
        .blob-1 { width: 600px; height: 600px; background: var(--accent);  top: -200px; left: -100px; }
        .blob-2 { width: 500px; height: 500px; background: var(--accent2); bottom: -150px; right: -100px; }

        /* ── LAYOUT ── */
        .container {
            position: relative; z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem 4rem;
        }

        /* ── HEADER ── */
        header {
            text-align: center;
            padding: 4rem 1rem 3rem;
            position: relative; z-index: 1;
        }
        .badge {
            display: inline-block;
            font-family: 'Space Mono', monospace;
            font-size: .7rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--accent2);
            border: 1px solid var(--accent2);
            padding: .3rem .9rem;
            border-radius: 999px;
            margin-bottom: 1.4rem;
        }
        header h1 {
            font-size: clamp(2rem, 5vw, 3.4rem);
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, var(--highlight) 0%, var(--accent2) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: .8rem;
        }
        header p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 480px;
            margin: 0 auto;
        }

        /* ── BUTTON ── */
        .btn-fetch {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            margin: 2rem auto 0;
            padding: .85rem 2.2rem;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, filter .2s;
            box-shadow: 0 0 30px rgba(59,130,246,.35);
        }
        .btn-fetch:hover  { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 0 45px rgba(59,130,246,.55); }
        .btn-fetch:active { transform: translateY(0);    filter: brightness(.95); }
        .btn-fetch svg    { flex-shrink: 0; }

        /* ── RESULT AREA ── */
        #result-area { margin-top: 2.5rem; min-height: 60px; }

        /* ── LOADING ── */
        .loading {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 1rem; padding: 3rem;
            color: var(--muted); font-size: .9rem;
        }
        .spinner {
            width: 42px; height: 42px;
            border: 3px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── STATS BAR ── */
        .stats-bar {
            display: flex; align-items: center; justify-content: space-between;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem 1.4rem;
            margin-bottom: 1.2rem;
            font-size: .85rem;
            animation: fadeUp .4s ease both;
        }
        .stats-bar .stat { color: var(--muted); }
        .stats-bar .stat span { color: var(--accent2); font-weight: 700; font-family: 'Space Mono', monospace; }
        .stats-bar .tag {
            background: rgba(16,185,129,.15);
            color: var(--success);
            border: 1px solid rgba(16,185,129,.3);
            border-radius: 6px;
            padding: .2rem .7rem;
            font-family: 'Space Mono', monospace;
            font-size: .72rem;
        }

        /* ── TABLE WRAPPER ── */
        .table-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            animation: fadeUp .45s ease .05s both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── TABLE ── */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead tr {
            background: var(--card);
            border-bottom: 1px solid var(--border);
        }
        thead th {
            font-family: 'Space Mono', monospace;
            font-size: .7rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 1rem 1.2rem;
            text-align: left;
            white-space: nowrap;
        }
        thead th:first-child { padding-left: 1.6rem; }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }
        tbody tr:last-child  { border-bottom: none; }
        tbody tr:hover       { background: var(--card); }

        tbody td {
            padding: 1rem 1.2rem;
            font-size: .9rem;
            color: var(--text);
            vertical-align: middle;
        }
        tbody td:first-child { padding-left: 1.6rem; }

        /* ── AVATAR CELL ── */
        .cell-nama { display: flex; align-items: center; gap: .8rem; }
        .avatar {
            width: 36px; height: 36px; flex-shrink: 0;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: .8rem;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
        }
        .nama-text   { font-weight: 600; color: var(--highlight); }
        .email-text  { font-size: .75rem; color: var(--muted); }

        /* ── NIM CHIP ── */
        .nim-chip {
            font-family: 'Space Mono', monospace;
            font-size: .78rem;
            color: var(--accent2);
            background: rgba(6,182,212,.1);
            border: 1px solid rgba(6,182,212,.25);
            border-radius: 6px;
            padding: .2rem .65rem;
            white-space: nowrap;
        }

        /* ── KELAS BADGE ── */
        .kelas-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px;
            border-radius: 8px;
            background: rgba(59,130,246,.15);
            border: 1px solid rgba(59,130,246,.3);
            color: var(--accent);
            font-weight: 800; font-size: .85rem;
        }

        /* ── PRODI ── */
        .prodi-text { color: var(--text); font-size: .88rem; }

        /* ── ERROR BOX ── */
        .error-box {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.3);
            border-radius: 12px;
            padding: 1.5rem 2rem;
            color: #f87171;
            text-align: center;
            animation: fadeUp .35s ease;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            table thead { display: none; }
            table, tbody, tr, td { display: block; }
            tbody tr {
                border: 1px solid var(--border);
                border-radius: 12px;
                margin-bottom: .8rem;
                padding: .8rem 1rem;
            }
            tbody td { padding: .35rem 0; font-size: .85rem; }
            tbody td::before {
                content: attr(data-label) ': ';
                font-size: .7rem; font-family: 'Space Mono', monospace;
                text-transform: uppercase; letter-spacing: .08em;
                color: var(--muted); display: block;
                margin-bottom: .15rem;
            }
            .cell-nama { flex-direction: row; }
        }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            color: var(--muted);
            font-size: .78rem;
            padding: 2rem;
            position: relative; z-index: 1;
        }
        footer span { color: var(--accent); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    @yield('content')

    <footer>
        Tugas Praktikum &nbsp;·&nbsp; Laravel + AJAX &nbsp;·&nbsp; Dibuat dengan <span>♥</span>
    </footer>

    @stack('scripts')
</body>
</html>
