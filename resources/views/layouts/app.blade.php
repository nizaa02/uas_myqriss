<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Myqriss')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <i class="bi bi-qr-code"></i>
            <span>Myqriss</span>
        </div>
        <div class="user-label">Sistem Keuangan UMKM</div>
    </header>
    <div class="app-container">
        <aside class="sidebar">
            <h6 class="sidebar-heading">MENU UTAMA</h6>

            <nav class="sidebar-menu">
                <a href="{{ route('dashboard') }}"
                    class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('business.index') }}"
                    class="menu-link {{ request()->routeIs('business.*') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i>
                    <span>Bisnis Saya</span>
                </a>

                <a href="{{ route('qris.index') }}"
                    class="menu-link {{ request()->routeIs('qris.*') ? 'active' : '' }}">
                    <i class="bi bi-qr-code"></i>
                    <span>QRISS</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                    class="menu-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transaksi</span>
                </a>
                
                <a href="{{ route('capital.index') }}"
                    class="menu-link {{ request()->routeIs('capital.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Modal</span>
                </a>
                <a href="{{ route('reports.index') }}"
                    class="menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Laporan</span>
                </a>
            </nav>
            <div class="sidebar-divider"></div>
            <h6 class="sidebar-heading settings-heading">PENGATURAN</h6>
            <nav class="sidebar-menu">
                <a href="{{ route('settings.index') }}"
                    class="menu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan Akun</span>
                </a>
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="menu-link"
                    style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        </aside>
        <main class="main-content">
            @yield('content')

            <button id="enableNotificationSound" type="button"
                style="margin: 15px; padding: 10px 16px; cursor: pointer;">
                Aktifkan Suara Notifikasi
            </button>

            <div id="paymentNotification"
                style="display:none;
                margin:15px;
                padding:15px;
                background:#d1fae5;
                color:#065f46;
                border:1px solid #10b981;
                border-radius:8px;">
            </div>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('enableNotificationSound');
        const notification = document.getElementById('paymentNotification');

        let audioContext = null;
        let lastChecked = new Date().toISOString();
        let knownPayments = new Set();

        button.addEventListener('click', function () {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;

            if (!AudioContextClass) {
                alert('Browser tidak mendukung suara notifikasi.');
                return;
            }

            audioContext = new AudioContextClass();

            audioContext.resume().then(() => {
                button.textContent = 'Suara Notifikasi Aktif';
                button.disabled = true;

                checkPayments();
            });
        });

        function playNotificationSound() {
            if (!audioContext) return;

            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();

            oscillator.connect(gain);
            gain.connect(audioContext.destination);

            oscillator.frequency.value = 880;
            gain.gain.value = 0.15;

            oscillator.start();
            oscillator.stop(audioContext.currentTime + 0.25);
        }

        function checkPayments() {
            fetch(`{{ route('payment.notifications') }}?since=${encodeURIComponent(lastChecked)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Gagal memeriksa pembayaran');
                return response.json();
            })
            .then(data => {
                lastChecked = data.checked_at;

                data.payments.forEach(payment => {
                    if (knownPayments.has(payment.id)) return;

                    knownPayments.add(payment.id);
                    playNotificationSound();

                    notification.style.display = 'block';
                    notification.innerHTML = `
                        <strong>✓ Pembayaran Berhasil!</strong><br>
                        Bisnis: ${payment.business}<br>
                        Nominal: Rp${payment.amount.toLocaleString('id-ID')}<br>
                        Kode: ${payment.code}
                    `;
                });
            })
            .catch(error => console.error(error));
        }

        setInterval(checkPayments, 5000);
    });
    </script>
</body>
</html>