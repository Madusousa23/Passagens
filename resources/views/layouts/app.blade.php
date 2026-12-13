<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Alerta de Passagens')</title>
    <style>
        :root { --bg:#f6f7f9; --fg:#1c2330; --muted:#5b6678; --card:#fff; --line:#dfe3ea; --accent:#1f6feb; --ok:#1a7f37; --err:#cf222e; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#12151b; --fg:#e8ebf0; --muted:#9aa4b5; --card:#1b2029; --line:#2b3340; --accent:#58a6ff; --ok:#3fb950; --err:#f85149; }
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, sans-serif; background:var(--bg); color:var(--fg); line-height:1.5; }
        main { max-width: 640px; margin: 0 auto; padding: 24px 16px 64px; }
        h1 { font-size: 1.5rem; margin: 0 0 4px; }
        p.sub { color: var(--muted); margin: 0 0 20px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:20px; margin-bottom:16px; }
        label { display:block; font-weight:600; font-size:.9rem; margin:14px 0 4px; }
        input { width:100%; padding:10px; font:inherit; color:inherit; background:transparent; border:1px solid var(--line); border-radius:8px; }
        .row { display:grid; grid-template-columns: 1fr 1fr; gap:12px; }
        .airport-picker { position:relative; min-width:0; }
        .airport-suggestions { position:absolute; z-index:2; top:100%; left:0; right:0; max-height:240px; overflow-y:auto; background:var(--card); border:1px solid var(--line); border-radius:8px; box-shadow:0 8px 20px rgb(0 0 0 / 12%); }
        .airport-option { display:flex; align-items:center; justify-content:space-between; gap:12px; width:100%; margin:0; padding:10px 12px; color:var(--fg); text-align:left; background:transparent; border:0; border-radius:0; cursor:pointer; }
        .airport-option + .airport-option { border-top:1px solid var(--line); }
        .airport-option:hover, .airport-option.is-active { background:var(--bg); }
        .airport-option-details { display:flex; flex-direction:column; min-width:0; }
        .airport-option-name { overflow:hidden; color:var(--muted); font-size:.8rem; text-overflow:ellipsis; white-space:nowrap; }
        .airport-code { flex:none; color:var(--accent); font-weight:700; }
        .airport-empty { padding:12px; color:var(--muted); font-size:.9rem; }
        button { margin-top:20px; padding:11px 18px; font:inherit; font-weight:600; color:#fff; background:var(--accent); border:0; border-radius:8px; cursor:pointer; }
        button.danger { background:var(--err); margin-top:0; }
        .error { color:var(--err); font-size:.85rem; margin-top:4px; }
        .flash { color:var(--ok); border:1px solid var(--ok); border-radius:8px; padding:10px 14px; margin-bottom:16px; }
        .hint { color:var(--muted); font-size:.8rem; }
        table { width:100%; border-collapse:collapse; font-size:.9rem; }
        th, td { text-align:left; padding:8px 6px; border-bottom:1px solid var(--line); }
        .scroll { overflow-x:auto; }
        .big { font-size:1.6rem; font-weight:700; }
    </style>
</head>
<body>
<main>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
