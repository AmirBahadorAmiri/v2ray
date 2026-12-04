<?php
function parseConfigInfo($config)
{
    $protocol = 'UNKNOWN';
    $host = 'نامشخص';
    $port = '-';

    if (preg_match('/^(vless|trojan|vmess|ss|http|https):\/\//i', $config, $matches)) {
        $protocol = strtoupper($matches[1]);
    }

    if (preg_match('/^(?:vless|trojan|vmess|ss|http|https):\/\/[^@]*@([^\/:?#]+)(?::(\d+))?/i', $config, $matches)) {
        $host = $matches[1];
        $port = $matches[2] ?? '-';
    }

    $hostDisplay = $host;
    if (strlen($hostDisplay) > 24) {
        $hostDisplay = substr($hostDisplay, 0, 24) . '…';
    }

    return [
        'protocol' => $protocol,
        'host' => $host,
        'host_display' => $hostDisplay,
        'port' => $port,
        'config' => $config,
    ];
}

//$subUrl = "https://raw.githubusercontent.com/AmirBahadorAmiri/v2raysub/refs/heads/main/sub.txt";
$subUrl = "./sub.txt";
$configs = [];

$content = @file_get_contents($subUrl);
if ($content !== false) {
    $lines = explode("\n", trim($content));
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== "") {
            $configs[] = $line;
        }
    }
    shuffle($configs);
    $configs = array_slice($configs, 0, 50);
} else {
    $error = "خطا در دریافت فایل اشتراک.";
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>کانفیگ‌های V2ray</title>
    <link rel="icon" type="image/png" href="v2rayn.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        :root {
            --bg: #050814;
            --bg-2: #080d1f;
            --surface: rgba(17, 24, 45, 0.66);
            --surface-solid: #101830;
            --surface-2: rgba(255, 255, 255, 0.04);
            --text: #eef2ff;
            --muted: #8b96b5;
            --border: rgba(148, 163, 184, 0.14);
            --border-strong: rgba(148, 163, 184, 0.26);
            --accent: #22d3ee;
            --accent-2: #818cf8;
            --accent-3: #c084fc;
            --glow: rgba(34, 211, 238, 0.16);
            --button: rgba(255, 255, 255, 0.05);
            --button-text: #dbe4ff;
            --card-shadow: 0 24px 60px -24px rgba(0, 0, 0, 0.7);
            --success: #34d399;
            --warning: #fbbf24;
        }

        body[data-theme="light"] {
            --bg: #eef2fb;
            --bg-2: #e4eaf7;
            --surface: rgba(255, 255, 255, 0.78);
            --surface-solid: #ffffff;
            --surface-2: rgba(15, 23, 42, 0.04);
            --text: #0f172a;
            --muted: #5b6a8a;
            --border: rgba(15, 23, 42, 0.09);
            --border-strong: rgba(15, 23, 42, 0.16);
            --accent: #0284c7;
            --accent-2: #4f46e5;
            --accent-3: #9333ea;
            --glow: rgba(79, 70, 229, 0.14);
            --button: rgba(255, 255, 255, 0.9);
            --button-text: #1e293b;
            --card-shadow: 0 20px 45px -20px rgba(30, 41, 59, 0.22);
            --success: #059669;
            --warning: #b45309;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Vazirmatn", "Segoe UI", Tahoma, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            transition: background 0.35s ease, color 0.35s ease;
            overflow-x: hidden;
        }

        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: -2;
            background:
                radial-gradient(1100px 520px at 85% -10%, var(--glow), transparent 60%),
                radial-gradient(900px 480px at 0% 100%, rgba(129, 140, 248, 0.12), transparent 55%),
                linear-gradient(180deg, var(--bg), var(--bg-2));
        }

        .orb {
            position: fixed;
            z-index: -1;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.5;
            pointer-events: none;
            animation: drift 16s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 420px;
            height: 420px;
            top: -140px;
            left: -120px;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.35), transparent 70%);
        }

        .orb-2 {
            width: 480px;
            height: 480px;
            bottom: -180px;
            right: -140px;
            background: radial-gradient(circle, rgba(192, 132, 252, 0.28), transparent 70%);
            animation-delay: -8s;
        }

        @keyframes drift {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to   { transform: translate3d(60px, 40px, 0) scale(1.15); }
        }

        body[data-theme="light"] .orb { opacity: 0.35; }

        .grid-lines {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.05) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 90% 60% at 50% 0%, #000 30%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse 90% 60% at 50% 0%, #000 30%, transparent 75%);
        }

        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 18px 64px;
        }

        .glass {
            background: var(--surface);
            backdrop-filter: blur(18px) saturate(140%);
            -webkit-backdrop-filter: blur(18px) saturate(140%);
            border: 1px solid var(--border);
        }

        .panel {
            border-radius: 28px;
            box-shadow: var(--card-shadow);
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 30px 30px;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent-2), var(--accent-3), var(--accent));
            background-size: 300% 100%;
            animation: shimmer 6s linear infinite;
        }

        @keyframes shimmer {
            to { background-position: -300% 0; }
        }

        .logo-badge {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.18), rgba(129, 140, 248, 0.18));
            border: 1px solid var(--border-strong);
            box-shadow: 0 10px 30px -10px var(--glow), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .logo-badge img {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 12px;
        }

        .hero-title {
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin: 0;
            background: linear-gradient(120deg, var(--text) 30%, var(--accent) 55%, var(--accent-2) 80%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-sub {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .stat-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 18px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--muted);
            font-size: 13px;
        }

        .stat-chip b {
            font-size: 20px;
            font-weight: 800;
            color: var(--accent);
        }

        /* ---------- Toolbar ---------- */
        .toolbar {
            margin-top: 22px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .search-wrap {
            position: relative;
            flex: 1 1 260px;
        }

        .search-wrap i {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 13px;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 12px 42px 12px 16px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .search-input::placeholder { color: var(--muted); }

        .search-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--glow);
        }

        .filter-chip {
            padding: 11px 18px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-chip:hover {
            border-color: var(--border-strong);
            color: var(--text);
        }

        .filter-chip.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 24px -8px var(--glow);
        }

        /* ---------- Cards ---------- */
        .card {
            position: relative;
            border-radius: 26px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
            animation: rise 0.5s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }

        .card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(135deg, transparent 35%, var(--accent) 100%);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: var(--border-strong);
            box-shadow: 0 34px 70px -30px rgba(0, 0, 0, 0.75), 0 0 40px -18px var(--glow);
        }

        .card:hover::after { opacity: 1; }

        .card.hidden-card { display: none; }

        @keyframes rise {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-index {
            font-variant-numeric: tabular-nums;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--surface-2);
        }

        .meta-box {
            position: relative;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 12px 14px;
            min-width: 0;
            transition: border-color 0.25s ease, background 0.25s ease;
        }

        .meta-box:hover {
            border-color: var(--border-strong);
        }

        .meta-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .meta-label i { font-size: 10px; color: var(--accent); }

        .meta-value {
            font-weight: 700;
            font-size: 14px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            direction: rtl;
            unicode-bidi: plaintext;
        }

        .meta-value.mono {
            font-family: "JetBrains Mono", ui-monospace, Consolas, monospace;
            direction: ltr;
            unicode-bidi: embed;
            text-align: right;
        }

        /* ---------- Buttons ---------- */
        .btn {
            border: none;
            border-radius: 14px;
            padding: 11px 16px;
            font-weight: 600;
            font-size: 13px;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .btn:active { transform: scale(0.97); }

        .btn-secondary {
            background: var(--button);
            color: var(--button-text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            border-color: var(--border-strong);
            box-shadow: 0 8px 20px -12px rgba(0, 0, 0, 0.6);
            transform: translateY(-2px);
        }

        .btn-copy:hover {
            color: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 8px 24px -12px var(--glow);
        }

        .btn:disabled { opacity: 0.7; cursor: wait; }

        /* ---------- Pills ---------- */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.5px;
            border: 1px solid transparent;
        }

        .pill::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            box-shadow: 0 0 10px currentColor;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            50% { opacity: 0.4; }
        }

        .pill-vless {
            background: rgba(16, 185, 129, 0.12);
            color: var(--success);
            border-color: rgba(16, 185, 129, 0.28);
        }

        .pill-trojan {
            background: rgba(245, 158, 11, 0.12);
            color: var(--warning);
            border-color: rgba(245, 158, 11, 0.28);
        }

        .pill-other {
            background: rgba(129, 140, 248, 0.12);
            color: var(--accent-2);
            border-color: rgba(129, 140, 248, 0.28);
        }

        /* ---------- Theme toggle ---------- */
        .theme-toggle {
            background: var(--button);
            color: var(--button-text);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 12px 18px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
            font-size: 13px;
            font-family: inherit;
            transition: all 0.25s ease;
        }

        .theme-toggle:hover {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--glow);
            transform: translateY(-2px);
        }

        .theme-toggle i { color: var(--accent); }

        /* ---------- Modal ---------- */
        #qrModal {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: opacity 0.25s ease;
        }

        #qrModal.hidden { opacity: 0; pointer-events: none; display: none; }

        .modal-card {
            background: var(--surface-solid);
            border: 1px solid var(--border-strong);
            border-radius: 28px;
            box-shadow: 0 40px 90px -30px rgba(0, 0, 0, 0.8);
            animation: pop 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes pop {
            from { opacity: 0; transform: scale(0.92) translateY(14px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .close-x {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--muted);
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .close-x:hover {
            color: #f87171;
            border-color: rgba(248, 113, 113, 0.4);
            background: rgba(248, 113, 113, 0.08);
        }

        #qrcode img, #qrcode canvas { border-radius: 12px; }

        /* ---------- Toast ---------- */
        #toast {
            position: fixed;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            z-index: 60;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            background: var(--surface-solid);
            border: 1px solid var(--border-strong);
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.6);
            opacity: 0;
            pointer-events: none;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
        }

        #toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        #toast.ok i { color: var(--success); }
        #toast.bad i { color: #f87171; }

        /* ---------- Empty ---------- */
        .empty-state {
            display: none;
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 42px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-strong), transparent);
            margin: 18px 0;
        }

        footer.site-footer {
            margin-top: 48px;
            text-align: center;
            color: var(--muted);
            font-size: 12.5px;
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border-radius: 99px;
            border: 3px solid var(--bg);
        }

        ::selection {
            background: rgba(34, 211, 238, 0.3);
        }
    </style>
</head>
<body data-theme="dark">
    <div class="bg-scene"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="grid-lines"></div>

    <div class="page-shell">
        <header class="glass panel hero">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-4">
                    <div class="logo-badge">
                        <img src="v2rayn.png" alt="V2Ray logo" />
                    </div>
                    <div>
                        <h1 class="hero-title">کانفیگ‌های V2Ray</h1>
                        <p class="hero-sub">کلکسیون سرورهای آماده — کپی کن، اسکن کن، وصل شو</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="stat-chip">
                        <b><?= count($configs) ?></b>
                        <span>کانفیگ فعال</span>
                    </div>

                    <button id="themeToggle" class="theme-toggle" type="button">
                        <i id="themeIcon" class="fa-solid fa-moon"></i>
                        <span id="themeLabel">تم تیره</span>
                    </button>
                </div>
            </div>
        </header>

        <?php if (isset($error)): ?>
            <div class="glass panel mt-6 p-6 text-center" style="border-color: rgba(239, 68, 68, 0.35); color: #fda4af;">
                <i class="fa-solid fa-circle-exclamation ml-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php else: ?>
            <div class="toolbar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input id="searchInput" class="search-input" type="text" placeholder="جستجوی IP، پورت یا پروتکل…" autocomplete="off">
                </div>
                <button type="button" class="filter-chip active" data-filter="all">همه</button>
                <button type="button" class="filter-chip" data-filter="VLESS">VLESS</button>
                <button type="button" class="filter-chip" data-filter="TROJAN">Trojan</button>
                <button type="button" class="filter-chip" data-filter="VMESS">VMESS</button>
            </div>

            <div id="cardGrid" class="grid gap-5 md:grid-cols-2 mt-6">
                <?php foreach ($configs as $index => $config):
                    $info = parseConfigInfo($config);
                    $isVless = stripos($info['protocol'], 'VLESS') !== false;
                    $isTrojan = stripos($info['protocol'], 'TROJAN') !== false;
                    $pillClass = $isVless ? 'pill-vless' : ($isTrojan ? 'pill-trojan' : 'pill-other');
                ?>
                    <article class="glass card p-5" style="animation-delay: <?= min($index * 40, 600) ?>ms" data-protocol="<?= htmlspecialchars($info['protocol']) ?>" data-search="<?= htmlspecialchars(mb_strtolower($info['host'] . ' ' . $info['port'] . ' ' . $info['protocol'])) ?>">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="pill <?= $pillClass ?>">
                                <?= htmlspecialchars($info['protocol']) ?>
                            </span>
                            <span class="card-index">#<?= $index + 1 ?></span>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-[1.6fr_0.7fr_1fr] gap-3 mb-4">
                            <div class="meta-box">
                                <span class="meta-label"><i class="fa-solid fa-network-wired"></i> IP / هاست</span>
                                <div class="meta-value mono" title="<?= htmlspecialchars($info['host']) ?>"><?= htmlspecialchars($info['host_display']) ?></div>
                            </div>
                            <div class="meta-box">
                                <span class="meta-label"><i class="fa-solid fa-door-closed"></i> پورت</span>
                                <div class="meta-value mono"><?= htmlspecialchars($info['port']) ?></div>
                            </div>
                            <div class="meta-box">
                                <span class="meta-label"><i class="fa-solid fa-shuffle"></i> نوع اتصال</span>
                                <div class="meta-value"><?= htmlspecialchars($info['protocol']) ?></div>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <div class="flex flex-wrap justify-between gap-2 action-row">
                            <button type="button" class="btn btn-secondary btn-copy copy-btn" data-config="<?= htmlspecialchars($config, ENT_QUOTES) ?>">
                                <i class="fa-solid fa-copy"></i>
                                کپی کانفیگ
                            </button>

                            <button type="button" class="btn btn-secondary" onclick="openV2rayNg('<?= htmlspecialchars($config, ENT_QUOTES) ?>')">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                                V2RayNG
                            </button>

                            <button type="button" class="btn btn-secondary" onclick="showQR('<?= htmlspecialchars($config, ENT_QUOTES) ?>')">
                                <i class="fa-solid fa-qrcode"></i>
                                QR Code
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div id="emptyState" class="empty-state glass panel">
                <i class="fa-regular fa-face-frown"></i>
                <p class="font-bold text-lg mb-1" style="color: var(--text);">نتیجه‌ای پیدا نشد</p>
                <p class="text-sm">عبارت جستجو یا فیلتر را تغییر دهید.</p>
            </div>
        <?php endif; ?>

        <footer class="site-footer">
            ساخته‌شده با <span style="color: var(--accent);">♥</span> — کانفیگ‌ها به‌صورت تصادفی نمایش داده می‌شوند
        </footer>
    </div>

    <div id="qrModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4" style="background: rgba(2, 6, 23, 0.7);">
        <div class="modal-card p-6 w-full max-w-sm">
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-extrabold flex items-center gap-2">
                    <i class="fa-solid fa-qrcode" style="color: var(--accent);"></i>
                    اسکن QR Code
                </h3>
                <button type="button" onclick="closeModal()" class="close-x">×</button>
            </div>
            <div id="qrcode" class="mx-auto flex justify-center rounded-2xl bg-white p-5"></div>
            <p class="mt-4 text-center text-xs" style="color: var(--muted);">با V2RayNG یا v2rayTun اسکن کنید</p>
        </div>
    </div>

    <div id="toast"><i class="fa-solid fa-circle-check"></i><span id="toastMsg"></span></div>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const themeLabel = document.getElementById('themeLabel');
        const storageKey = 'v2ray-theme';

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            document.body.setAttribute('data-theme', isDark ? 'dark' : 'light');
            themeIcon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            themeLabel.textContent = isDark ? 'تم روشن' : 'تم تیره';
            localStorage.setItem(storageKey, theme);
        }

        function initTheme() {
            const savedTheme = localStorage.getItem(storageKey);
            if (savedTheme) {
                applyTheme(savedTheme);
                return;
            }
            applyTheme(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        }

        themeToggle.addEventListener('click', () => {
            const nextTheme = document.body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
        });

        initTheme();

        /* ---------- Toast ---------- */
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('toastMsg');
        let toastTimer;

        function showToast(message, ok = true) {
            toastMsg.textContent = message;
            toast.className = ok ? 'show ok' : 'show bad';
            toast.querySelector('i').className = ok ? 'fa-solid fa-circle-check' : 'fa-solid fa-triangle-exclamation';
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
        }

        /* ---------- Copy ---------- */
        function copyText(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                return navigator.clipboard.writeText(text);
            }

            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.setAttribute('readonly', '');
            textArea.style.position = 'fixed';
            textArea.style.left = '-9999px';
            document.body.appendChild(textArea);
            textArea.select();
            const copied = document.execCommand('copy');
            document.body.removeChild(textArea);

            if (copied) {
                return Promise.resolve();
            }

            return Promise.reject(new Error('Copy failed'));
        }

        document.querySelectorAll('.copy-btn').forEach((button) => {
            button.addEventListener('click', function () {
                const config = this.dataset.config;
                const original = this.innerHTML;

                copyText(config)
                    .then(() => {
                        this.innerHTML = '<i class="fa-solid fa-check"></i> کپی شد';
                        showToast('کانفیگ کلیپ‌بورد شد');
                        setTimeout(() => {
                            this.innerHTML = original;
                        }, 1800);
                    })
                    .catch(() => {
                        this.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> خطا در کپی';
                        showToast('خطا در کپی کانفیگ', false);
                        setTimeout(() => {
                            this.innerHTML = original;
                        }, 1800);
                    });
            });
        });

        /* ---------- Search & Filter ---------- */
        const searchInput = document.getElementById('searchInput');
        const filterChips = document.querySelectorAll('.filter-chip');
        const cards = document.querySelectorAll('#cardGrid .card');
        const emptyState = document.getElementById('emptyState');
        let activeFilter = 'all';

        function applyFilters() {
            const q = (searchInput.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const matchFilter = activeFilter === 'all' || card.dataset.protocol === activeFilter;
                const matchSearch = !q || card.dataset.search.includes(q);
                const show = matchFilter && matchSearch;
                card.classList.toggle('hidden-card', !show);
                if (show) visible++;
            });

            if (emptyState) {
                emptyState.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);

        filterChips.forEach((chip) => {
            chip.addEventListener('click', function () {
                filterChips.forEach((c) => c.classList.remove('active'));
                this.classList.add('active');
                activeFilter = this.dataset.filter;
                applyFilters();
            });
        });

        /* ---------- V2RayNG ---------- */
        function openV2rayNg(config) {
            const encoded = encodeURIComponent(config);
            const url = `v2rayng://install-config?url=${encoded}`;
            window.location.href = url;
        }

        /* ---------- QR ---------- */
        function showQR(config) {
            const modal = document.getElementById('qrModal');
            const container = document.getElementById('qrcode');
            container.innerHTML = '';

            new QRCode(container, {
                text: config,
                width: 260,
                height: 260,
                colorDark: '#0f172a',
                colorLight: '#ffffff'
            });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('qrModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('qrModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>
