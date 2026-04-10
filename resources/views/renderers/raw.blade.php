<div style="background: var(--bg2); border: 0.5px solid var(--border); border-radius: 8px; padding: 24px; font-family: monospace;">
    <div style="font-size: 13px; font-weight: 600; color: var(--text2); margin-bottom: 16px; border-bottom: 0.5px solid var(--border); padding-bottom: 8px;">
        Raw Notification Data
    </div>
    <pre style="color: var(--text); font-size: 13px; line-height: 1.6; white-space: pre-wrap;">{{ json_encode($payload, JSON_PRETTY_PRINT) }}</pre>
</div>
