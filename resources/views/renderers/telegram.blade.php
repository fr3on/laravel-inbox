<div style="max-width: 450px; margin: 0 auto; display: flex; flex-direction: column; gap: 2px;">
    <div style="background: white; color: #000; padding: 10px 14px; border-radius: 12px 12px 12px 0; font-size: 14.5px; line-height: 1.4; border: 0.5px solid #e0e0e0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); position: relative;">
        <div style="white-space: pre-wrap;">{{ $content }}</div>
        
        @if(!empty($buttons))
            <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                @foreach($buttons as $row)
                    @if(is_array($row))
                        <div style="display: flex; gap: 4px;">
                            @foreach($row as $button)
                                <div style="flex: 1; text-align: center; background: #f1f4f7; color: #2481cc; padding: 8px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                    {{ $button['text'] ?? 'Button' }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Handle flat array --}}
                    @endif
                @endforeach
            </div>
        @endif
        
        <div style="text-align: right; font-size: 10px; color: #999; margin-top: 4px;">12:00 PM ✓✓</div>
    </div>
    <div style="font-size: 11px; color: var(--text3); margin-top: 4px; align-self: flex-start; margin-left: 4px;">
        Telegram Chat: {{ $chat_id }}
    </div>
</div>
