@extends('inbox::layout')

@section('content')
    @if($activeNotification)
        <div class="content-header">
            <div class="content-title">
                <span class="badge badge-{{ $activeNotification['channel'] }}" style="margin-right: 12px; font-size: 11px;">{{ $activeNotification['channel'] }}</span>
                {{ $activeNotification['summary'] }}
                
                <div style="margin-left: auto; display: flex; gap: 8px;">
                    <form action="{{ route('inbox.resend', $activeNotification['id']) }}" method="POST">
                        @csrf
                        <button type="button" class="btn btn-ghost" style="color: var(--accent); border-color: var(--accent);" onclick="confirmAction(this, 'Resend Notification', 'This will trigger a new notification to the recipient. Continue?')">Resend</button>
                    </form>
                    <form action="{{ route('inbox.delete', $activeNotification['id']) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <button type="button" class="btn btn-ghost" style="color: var(--red);" onclick="confirmAction(this, 'Delete Notification', 'Are you sure you want to delete this notification?', true)">Delete</button>
                    </form>
                </div>
            </div>
            
            @if(session('success'))
                <div style="background: var(--green-bg); color: var(--green-text); padding: 8px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: var(--coral-bg); color: var(--coral-text); padding: 8px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 13px;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="content-sub">
                {{ $activeNotification['notification_class'] }} • Sent to {{ class_basename($activeNotification['notifiable_type']) }} #{{ $activeNotification['notifiable_id'] }}
            </div>
            
            <div class="tabs">
                <div class="tab active" onclick="switchTab('preview', this)">Preview</div>
                <div class="tab" onclick="switchTab('payload', this)">Raw Payload</div>
                <div class="tab" onclick="switchTab('notifiable', this)">Notifiable Model</div>
                <div class="tab" onclick="switchTab('timeline', this)">Timeline ({{ count($history) }})</div>
            </div>
        </div>

        <div class="preview-area">
            <div id="tab-preview" class="tab-content active" style="padding: 40px 20px;">
                <div class="simulation-container">
                    @include($preview['view'], $preview['data'])
                </div>
            </div>

            <div id="tab-payload" class="tab-content">
                <pre class="json-viewer">{{ json_encode($activeNotification['payload'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>

            <div id="tab-notifiable" class="tab-content">
                @if($notifiableAttributes)
                    <pre class="json-viewer">{{ json_encode($notifiableAttributes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                @else
                    <div style="padding: 60px; text-align: center; color: var(--text3);">
                        <div style="font-size: 48px; margin-bottom: 20px;">👤</div>
                        <div style="font-weight: 600; font-size: 16px; color: var(--text2);">Model not found</div>
                        <p style="margin-top: 8px;">Could not retrieve the attributes for this {{ class_basename($activeNotification['notifiable_type']) }}.</p>
                    </div>
                @endif
            </div>

            <div id="tab-timeline" class="tab-content">
                <div class="timeline-container">
                    @foreach($history as $item)
                        <div class="timeline-item {{ $item['id'] === $activeNotification['id'] ? 'active' : '' }}">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-meta">
                                    <span class="timeline-time">{{ \Carbon\Carbon::parse($item['created_at'])->format('M j, H:i:s') }}</span>
                                    @if($item['id'] === $activeNotification['id'])
                                        <span class="badge" style="background: var(--accent); color: white; margin-left: 8px;">Current</span>
                                    @endif
                                </div>
                                <div class="timeline-summary">{{ $item['summary'] }}</div>
                                <a href="{{ route('inbox.index', ['id' => $item['id']]) }}" class="timeline-link">View Event</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <style>
            .content-header { padding: 30px 40px 0; border-bottom: 0.5px solid var(--border); background: var(--bg3); position: sticky; top: 0; z-index: 5; }
            .content-title { 
                font-size: 24px; font-weight: 700; color: var(--text); margin-bottom: 4px; 
                display: flex; align-items: center; flex-wrap: wrap; gap: 12px;
            }
            .content-sub { font-size: 13px; color: var(--text3); margin-bottom: 24px; font-family: ui-monospace, monospace; word-break: break-all; }
            
            .tabs { 
                display: flex; gap: 20px; overflow-x: auto; white-space: nowrap;
                -ms-overflow-style: none; scrollbar-width: none;
            }
            .tabs::-webkit-scrollbar { display: none; }

            .tab { 
                padding-bottom: 12px; font-size: 13px; font-weight: 600; color: var(--text3); 
                cursor: pointer; position: relative; transition: color 0.2s; flex-shrink: 0;
            }
            .tab:hover { color: var(--text); }
            .tab.active { color: var(--accent); }
            .tab.active::after {
                content: ''; position: absolute; bottom: 0; left: 0; right: 0;
                height: 2px; background: var(--accent); border-radius: 2px 2px 0 0;
            }

            .tab-content { display: none; }
            .tab-content.active { display: block; }
            
            .preview-area { overflow-x: hidden; }

            .json-viewer {
                padding: 30px 40px; font-family: ui-monospace, SFMono-Regular, monospace;
                font-size: 12px; line-height: 1.6; color: var(--text2);
                white-space: pre-wrap; word-break: break-all;
                background: var(--bg3);
            }

            /* Simulation Scaler */
            .simulation-container {
                max-width: 100%; overflow-x: auto; display: flex; flex-direction: column; align-items: center;
                padding: 20px 0;
            }

            @media (max-width: 640px) {
                .content-header { padding: 20px 20px 0; }
                .content-title { font-size: 18px; }
                .tab { font-size: 12px; padding-bottom: 8px; }
                .preview-area { padding: 0 !important; }
            }

            /* Timeline Styling */
            .timeline-container { padding: 40px; }
            .timeline-item { position: relative; padding-left: 30px; border-left: 1px solid var(--border); padding-bottom: 30px; }
            .timeline-item:last-child { border-left-color: transparent; padding-bottom: 0; }
            .timeline-dot {
                position: absolute; left: -5px; top: 0; width: 9px; height: 9px;
                border-radius: 50%; background: var(--border); border: 2px solid var(--bg);
            }
            .timeline-item.active .timeline-dot { background: var(--accent); }
            .timeline-item.active { border-left-color: var(--accent); }
            
            .timeline-content { top: -4px; position: relative; }
            .timeline-meta { display: flex; align-items: center; margin-bottom: 4px; }
            .timeline-time { font-size: 12px; font-weight: 600; color: var(--text3); }
            .timeline-summary { font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
            .timeline-link { font-size: 12px; color: var(--accent); text-decoration: none; font-weight: 600; }
            .timeline-link:hover { text-decoration: underline; }
        </style>

        <script>
            function switchTab(tabName, el) {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                el.classList.add('active');
                document.getElementById('tab-' + tabName).classList.add('active');
                
                sessionStorage.setItem('inbox_active_tab', tabName);
            }

            window.addEventListener('DOMContentLoaded', () => {
                const savedTab = sessionStorage.getItem('inbox_active_tab');
                if (savedTab) {
                    const tabEl = Array.from(document.querySelectorAll('.tab')).find(t => t.innerText.toLowerCase().includes(savedTab));
                    if (tabEl) switchTab(savedTab, tabEl);
                }
            });
        </script>
    @else
        <div style="flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; padding: 40px;">
            <div>
                <div style="font-size: 64px; margin-bottom: 24px; opacity: 0.5;">📪</div>
                <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 8px;">No notifications caught yet</h2>
                <p style="color: var(--text3); max-width: 300px;">Trigger a notification in your application to see it intercepted here.</p>
            </div>
        </div>
    @endif
@endsection
