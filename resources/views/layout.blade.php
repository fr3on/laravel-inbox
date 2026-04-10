<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Inbox</title>
    <style>
        :root {
            --bg: #faf9f7; --bg2: #f1efe8; --bg3: #fff;
            --text: #1a1a18; --text2: #5f5e5a; --text3: #888780;
            --border: rgba(0,0,0,0.10); --border2: rgba(0,0,0,0.07);
            --accent: #185fa5; --accent-light: #e6f1fb;
            --red: #e24b4a; --amber: #ef9f27; --green: #639922;
            
            --blue-bg: #e6f1fb; --blue-text: #185fa5;
            --green-bg: #eaf3de; --green-text: #3b6d11;
            --purple-bg: #eeedfe; --purple-text: #534ab7;
            --teal-bg: #e1f5ee; --teal-text: #0f6e56;
            --coral-bg: #faece7; --coral-text: #993c1d;
            --amber-bg: #faeeda; --amber-text: #854f0b;
            --pink-bg: #fbeaf0; --pink-text: #993556;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #1c1c1a; --bg2: #242422; --bg3: #2c2c2a;
                --text: #e8e6dc; --text2: #a8a69e; --text3: #6e6d68;
                --border: rgba(255,255,255,0.10); --border2: rgba(255,255,255,0.06);
                --accent: #378add; --accent-light: #042c53;
                
                --blue-bg: #042c53; --blue-text: #b5d4f4;
                --green-bg: #173404; --green-text: #c0dd97;
                --purple-bg: #26215c; --purple-text: #cecbf6;
                --teal-bg: #04342c; --teal-text: #9fe1cb;
                --coral-bg: #4a1b0c; --coral-text: #f0997b;
                --amber-bg: #412402; --amber-text: #fac775;
                --pink-bg: #4b1528; --pink-text: #ed93b1;
            }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg); color: var(--text);
            font-size: 14px; line-height: 1.5;
            height: 100vh; overflow: hidden;
        }
        .container { display: flex; flex-direction: column; height: 100%; }
        
        /* Topbar */
        .topbar {
            background: var(--bg3); border-bottom: 0.5px solid var(--border);
            padding: 10px 20px; display: flex; align-items: center; gap: 12px;
            z-index: 10;
        }
        .topbar-dots { display: flex; gap: 6px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }
        .topbar-title { font-size: 13px; font-weight: 600; color: var(--text2); }
        .topbar-actions { margin-left: auto; display: flex; gap: 10px; }
        
        /* Layout Panels */
        .main { display: flex; flex: 1; overflow: hidden; }
        .sidebar {
            width: 320px; background: var(--bg2);
            border-right: 0.5px solid var(--border);
            display: flex; flex-direction: column;
            overflow: hidden;
        }
        .sidebar-scrollable { flex: 1; overflow-y: auto; }
        .content { flex: 1; background: var(--bg3); overflow-y: auto; display: flex; flex-direction: column; }

        /* Sidebar items */
        .sidebar-header {
            padding: 16px 20px 8px; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; color: var(--text3);
            display: flex; justify-content: space-between; align-items: center;
        }
        .search-box { padding: 8px 16px 4px; }
        .search-input {
            width: 100%; background: var(--bg3); border: 0.5px solid var(--border);
            border-radius: 6px; padding: 6px 12px; font-size: 13px; color: var(--text);
            outline: none; transition: border-color 0.2s;
        }
        .search-input:focus { border-color: var(--accent); }
        
        /* Filter Chips */
        .filter-chips {
            display: flex; gap: 8px; padding: 8px 16px 16px; 
            overflow-x: auto; white-space: nowrap; -ms-overflow-style: none; scrollbar-width: none;
        }
        .filter-chips::-webkit-scrollbar { display: none; }
        .chip {
            font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px;
            background: var(--bg3); border: 0.5px solid var(--border);
            color: var(--text2); cursor: pointer; transition: all 0.2s;
        }
        .chip:hover { border-color: var(--text3); }
        .chip.active { background: var(--accent); color: white; border-color: var(--accent); }

        .notification-item {
            padding: 14px 20px; border-bottom: 0.5px solid var(--border2);
            cursor: pointer; transition: all 0.2s;
            text-decoration: none; color: inherit; display: block;
            border-left: 3px solid transparent;
        }
        .notification-item:hover { background: rgba(0,0,0,0.03); }
        .notification-item.active { 
            background: var(--accent-light); 
            border-left-color: var(--accent);
        }
        
        .item-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .badge {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            padding: 1px 6px; border-radius: 4px; letter-spacing: 0.02em;
        }
        .badge-mail { background: var(--blue-bg); color: var(--blue-text); }
        .badge-sms, .badge-vonage, .badge-twilio { background: var(--green-bg); color: var(--green-text); }
        .badge-database { background: var(--coral-bg); color: var(--coral-text); }
        .badge-slack { background: var(--purple-bg); color: var(--purple-text); }
        .badge-telegram { background: var(--teal-bg); color: var(--teal-text); }
        .badge-discord { background: var(--blue-bg); color: var(--blue-text); }
        .badge-push { background: var(--amber-bg); color: var(--amber-text); }
        .badge-whatsapp { background: var(--green-bg); color: var(--green-text); }
        
        .item-time { font-size: 11px; color: var(--text3); margin-left: auto; }
        .item-title { font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .item-sub { font-size: 12px; color: var(--text2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }

        /* Content Area */
        .preview-header { padding: 30px 40px; border-bottom: 0.5px solid var(--border2); }
        .preview-title { font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px; }
        .preview-meta { display: flex; gap: 20px; flex-wrap: wrap; font-size: 13px; color: var(--text2); }
        .meta-group { display: flex; gap: 6px; }
        .meta-label { color: var(--text3); }
        
        .tabs { display: flex; border-bottom: 0.5px solid var(--border2); padding: 0 40px; background: var(--bg); }
        .tab {
            padding: 12px 20px; font-size: 13px; font-weight: 600; color: var(--text3);
            cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s;
        }
        .tab:hover { color: var(--text2); }
        .tab.active { color: var(--accent); border-bottom-color: var(--accent); }
        
        .preview-body { padding: 40px; flex: 1; }
        
        /* Buttons */
        .btn {
            font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 6px;
            cursor: pointer; border: none; transition: background 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-ghost { background: transparent; color: var(--text2); }
        .btn-ghost:hover { background: var(--bg2); }
        .btn-danger { background: #fcebeb; color: #a32d2d; }
        @media (prefers-color-scheme: dark) {
            .btn-danger { background: #501313; color: #f7c1c1; }
        }

        /* Utils */
        .empty-state {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            height: 100%; color: var(--text3);
        }

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);
            display: none; align-items: center; justify-content: center; z-index: 1000;
            animation: fadeIn 0.2s ease;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: var(--bg3); border: 0.5px solid var(--border);
            border-radius: 12px; width: 340px; padding: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transform: scale(0.95); transition: transform 0.2s;
        }
        .modal-overlay.active .modal { transform: scale(1); }
        .modal-title { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
        .modal-message { font-size: 13px; color: var(--text2); line-height: 1.5; margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Mobile Responsive */
        .mobile-toggle { display: none; background: none; border: none; cursor: pointer; color: var(--text2); }
        @media (max-width: 768px) {
            .mobile-toggle { display: block; }
            .desktop-only { display: none; }
            .sidebar {
                position: fixed; left: -320px; top: 0; bottom: 0; z-index: 50;
                transition: left 0.3s ease; box-shadow: 5px 0 15px rgba(0,0,0,0.1);
            }
            .sidebar.active { left: 0; }
            .sidebar-overlay {
                display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.3); z-index: 40;
            }
            .sidebar-overlay.active { display: block; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="topbar">
            <button class="mobile-toggle" onclick="toggleSidebar()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
            <div class="topbar-dots desktop-only">
                <div class="dot" style="background: var(--red);"></div>
                <div class="dot" style="background: var(--amber);"></div>
                <div class="dot" style="background: var(--green);"></div>
            </div>
            <div class="topbar-title">Laravel Inbox</div>
            <div class="topbar-actions">
                <form action="{{ route('inbox.clear') }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-ghost" onclick="confirmAction(this, 'Clear All', 'This will permanently delete all captured notifications. Continue?', true)">Clear All</button>
                </form>
            </div>
        </header>

        <div class="main">
            <div class="sidebar-overlay" onclick="toggleSidebar()" id="sidebar-overlay"></div>
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    Notifications
                    <span id="notification-count">{{ count($notifications) }}</span>
                </div>
                <div class="search-box">
                    <input type="text" id="inbox-search" class="search-input" placeholder="Search..." onkeyup="filterInbox()">
                </div>
                <div class="filter-chips" id="channel-chips">
                    <div class="chip active" onclick="filterChannel('all', this)">All</div>
                    @php
                        $uniqueChannels = collect($notifications)->pluck('channel')->unique();
                    @endphp
                    @foreach($uniqueChannels as $channel)
                        <div class="chip" onclick="filterChannel('{{ $channel }}', this)">{{ ucfirst($channel) }}</div>
                    @endforeach
                </div>
                <div class="sidebar-scrollable">
                    <div class="sidebar-list" id="inbox-list">
                        @foreach($notifications as $notif)
                            <a href="{{ route('inbox.index', ['id' => $notif['id']]) }}" 
                               class="notification-item {{ ($activeId == $notif['id']) ? 'active' : '' }}"
                               data-channel="{{ $notif['channel'] }}"
                               data-content="{{ strtolower($notif['summary'] . ' ' . $notif['notification_class']) }}">
                                <div class="item-meta">
                                    <span class="badge badge-{{ $notif['channel'] }}">{{ $notif['channel'] }}</span>
                                    <span class="badge" style="background: var(--border); color: var(--text3);">{{ strtoupper($notif['environment'] ?? 'WEB') }}</span>
                                    <span class="item-time">
                                        {{ \Carbon\Carbon::parse($notif['created_at'])->diffForHumans(null, true) }}
                                    </span>
                                </div>
                                <div class="item-title">{{ $notif['summary'] }}</div>
                                <div class="item-sub">{{ class_basename($notif['notification_class']) }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal-overlay" id="confirm-modal">
        <div class="modal">
            <div class="modal-title" id="modal-title">Confirm Action</div>
            <div class="modal-message" id="modal-message">Are you sure you want to proceed?</div>
            <div class="modal-actions">
                <button class="btn btn-ghost" onclick="closeConfirm(false)">Cancel</button>
                <button class="btn" id="modal-confirm-btn" style="background: var(--accent); color: var(--bg); border: none;">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        let modalCallback = null;

        function showConfirm(title, message, callback, isDestructive = false) {
            document.getElementById('modal-title').innerText = title;
            document.getElementById('modal-message').innerText = message;
            const btn = document.getElementById('modal-confirm-btn');
            btn.style.background = isDestructive ? 'var(--red)' : 'var(--accent)';
            btn.innerText = isDestructive ? 'Delete' : 'Confirm';
            
            modalCallback = callback;
            document.getElementById('confirm-modal').classList.add('active');
        }

        function closeConfirm(confirmed) {
            document.getElementById('confirm-modal').classList.remove('active');
            if (confirmed && modalCallback) {
                modalCallback();
            }
            modalCallback = null;
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('sidebar-overlay').classList.toggle('active');
        }

        document.getElementById('modal-confirm-btn').onclick = () => closeConfirm(true);

        function confirmAction(el, title, message, isDestructive = false) {
            showConfirm(title, message, () => {
                el.closest('form').submit();
            }, isDestructive);
            return false;
        }
        let activeChannel = 'all';

        function filterChannel(channel, el) {
            activeChannel = channel;
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
            filterInbox();
        }

        function filterInbox() {
            const query = document.getElementById('inbox-search').value.toLowerCase();
            const items = document.querySelectorAll('.notification-item');
            let visibleCount = 0;

            items.forEach(item => {
                const channel = item.getAttribute('data-channel');
                const content = item.getAttribute('data-content');
                
                const matchesChannel = activeChannel === 'all' || channel === activeChannel;
                const matchesSearch = content.includes(query);

                if (matchesChannel && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            document.getElementById('notification-count').innerText = visibleCount;
        }

        // Initialize from URL if needed
        window.onload = function() {
            const params = new URLSearchParams(window.location.search);
            if (params.has('channel')) {
                const channel = params.get('channel');
                const chip = Array.from(document.querySelectorAll('.chip')).find(c => c.innerText.toLowerCase() === channel);
                if (chip) filterChannel(channel, chip);
            }
        };
    </script>
</body>
</html>
