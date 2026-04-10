<div style="background: #f1f1f1; border-radius: 40px; width: 320px; height: 620px; margin: 0 auto; border: 8px solid #333; position: relative; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
    {{-- Wallpaper --}}
    <div style="width: 100%; height: 100%; background: linear-gradient(180deg, #4b6cb7 0%, #182848 100%); position: absolute; z-index: 1;"></div>
    
    {{-- Top notch/status --}}
    <div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 150px; height: 25px; background: #333; border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; z-index: 10;"></div>
    <div style="position: absolute; top: 8px; left: 24px; color: white; font-size: 11px; font-weight: 600; z-index: 10;">9:41</div>
    <div style="position: absolute; top: 8px; right: 24px; display: flex; gap: 4px; z-index: 10;">
        <div style="width: 12px; height: 6px; border: 1px solid white; border-radius: 2px;"></div>
    </div>

    {{-- Notification Banner --}}
    <div style="position: absolute; top: 50px; left: 10px; right: 10px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 18px; padding: 12px; z-index: 20; box-shadow: 0 4px 12px rgba(0,0,0,0.1); font-family: -apple-system, sans-serif;">
        <div style="display: flex; gap: 10px;">
            <div style="width: 36px; height: 36px; background: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); flex-shrink: 0;">
                <div style="width: 24px; height: 24px; background: #185fa5; border-radius: 5px;"></div>
            </div>
            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                    <span style="font-weight: 700; font-size: 13px; color: #1a1a1a;">{{ $title }}</span>
                    <span style="font-size: 11px; color: #666;">now</span>
                </div>
                <div style="font-size: 13px; color: #1a1a1a; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    {{ $body }}
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div style="position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); width: 100px; height: 4px; background: rgba(255,255,255,0.5); border-radius: 2px; z-index: 10;"></div>
</div>

<div style="text-align: center; margin-top: 20px; color: var(--text3); font-size: 12px;">
    Mobile Push Notification Simulation
</div>
