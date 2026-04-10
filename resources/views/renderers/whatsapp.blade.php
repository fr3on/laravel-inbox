<div style="background: #e5ddd5; border-radius: 12px; max-width: 500px; margin: 0 auto; padding: 40px 20px; position: relative; border: 0.5px solid var(--border);">
    {{-- Chat Background Pattern (Simulated with a gradient) --}}
    <div style="position: absolute; inset: 0; opacity: 0.05; background-image: radial-gradient(#000 0.5px, transparent 0.5px); background-size: 10px 10px; pointer-events: none;"></div>

    <div style="max-width: 400px; margin: 0 auto; display: flex; flex-direction: column; gap: 4px; position: relative; z-index: 1;">
        <div style="align-self: flex-start; background: #fff; color: #111; padding: 8px 12px; border-radius: 0 8px 8px 8px; font-size: 14px; line-height: 1.4; box-shadow: 0 1px 1px rgba(0,0,0,0.1); position: relative;">
            <div style="white-space: pre-wrap;">{{ $content }}</div>
            <div style="text-align: right; font-size: 10px; color: #999; margin-top: 4px; display: flex; align-items: center; justify-content: flex-end; gap: 2px;">
                12:00 PM
            </div>
            
            {{-- Bubble Tail --}}
            <div style="position: absolute; top: 0; left: -8px; width: 0; height: 0; border-style: solid; border-width: 0 8px 10px 0; border-color: transparent #fff transparent transparent;"></div>
        </div>
        
        <div style="font-size: 11px; color: var(--text3); margin-top: 4px; align-self: flex-start; margin-left: 2px;">
            WhatsApp to: {{ $to }}
        </div>
    </div>
</div>

<div style="text-align: center; margin-top: 20px; color: var(--text3); font-size: 12px;">
    WhatsApp Business Simulation
</div>
