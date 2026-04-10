<div style="background: #313338; color: #dbdee1; border-radius: 8px; max-width: 600px; margin: 0 auto; padding: 16px; font-family: 'gg sans', 'Noto Sans', sans-serif;">
    <div style="display: flex; gap: 16px;">
        <div style="width: 40px; height: 40px; background: #5865f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0; font-weight: bold;">
            L
        </div>
        <div style="flex: 1;">
            <div style="margin-bottom: 4px;">
                <span style="color: #f2f3f5; font-weight: 600; font-size: 16px; margin-right: 4px;">{{ $username }}</span>
                <span style="background: #5865f2; font-size: 10px; font-weight: 500; padding: 1px 4px; border-radius: 3px; color: white; vertical-align: middle;">BOT</span>
                <span style="color: #949ba4; font-size: 12px; margin-left: 8px;">Today at 12:00 PM</span>
            </div>
            
            <div style="font-size: 16px; line-height: 1.375; margin-bottom: 8px;">
                {{ $content }}
            </div>

            @foreach($embeds as $embed)
                <div style="background: #2b2d31; border-left: 4px solid {{ $embed['color'] ?? '#1e1f22' }}; border-radius: 4px; padding: 12px 16px; margin-top: 8px; display: inline-block; min-width: 300px; max-width: 520px;">
                    @if(isset($embed['author']))
                        <div style="font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #f2f3f5;">{{ $embed['author']['name'] }}</div>
                    @endif
                    
                    @if(isset($embed['title']))
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px; color: #00a8fc; cursor: pointer;">{{ $embed['title'] }}</div>
                    @endif

                    @if(isset($embed['description']))
                        <div style="font-size: 14px; line-height: 1.125; color: #dbdee1; margin-bottom: 8px;">{{ $embed['description'] }}</div>
                    @endif

                    @if(isset($embed['fields']))
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 8px;">
                            @foreach($embed['fields'] as $field)
                                <div style="grid-column: {{ ($field['inline'] ?? false) ? 'span 1' : 'span 3' }};">
                                    <div style="font-size: 12px; font-weight: 600; color: #f2f3f5; margin-bottom: 2px;">{{ $field['name'] }}</div>
                                    <div style="font-size: 14px; color: #dbdee1;">{{ $field['value'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(isset($embed['footer']))
                        <div style="font-size: 12px; color: #dbdee1; margin-top: 8px;">{{ $embed['footer']['text'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
