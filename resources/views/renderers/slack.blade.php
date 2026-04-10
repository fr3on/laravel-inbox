<div style="background: white; border: 0.5px solid var(--border); border-radius: 8px; max-width: 600px; margin: 0 auto; padding: 20px; font-family: 'Lato', sans-serif; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="display: flex; gap: 12px; margin-bottom: 8px;">
        <div style="width: 36px; height: 36px; background: #e8e8e8; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #555; flex-shrink: 0;">
            APP
        </div>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                <span style="font-weight: 800; font-size: 15px;">Laravel App</span>
                <span style="background: #e8e8e8; font-size: 10px; font-weight: 700; padding: 1px 4px; border-radius: 3px; color: #666;">APP</span>
                <span style="color: #616061; font-size: 12px;">12:00 PM</span>
            </div>
            
            <div style="color: #1d1c1d; font-size: 15px; line-height: 1.46; word-break: break-word;">
                @if(empty($blocks))
                    {{ $content }}
                @else
                    @foreach($blocks as $block)
                        @if($block['type'] === 'header')
                            <div style="font-weight: 900; font-size: 18px; margin: 16px 0 8px;">
                                {{ $block['text']['text'] ?? '' }}
                            </div>
                        @elseif($block['type'] === 'section')
                            <div style="margin-bottom: 12px;">
                                @if(isset($block['text']))
                                    {!! nl2br(e($block['text']['text'] ?? '')) !!}
                                @endif
                                @if(isset($block['fields']))
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 8px;">
                                        @foreach($block['fields'] as $field)
                                            <div>{!! nl2br(e($field['text'] ?? '')) !!}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @elseif($block['type'] === 'divider')
                            <hr style="border: none; border-top: 0.5px solid #ddd; margin: 16px 0;">
                        @elseif($block['type'] === 'context')
                            <div style="display: flex; align-items: center; gap: 8px; color: #616061; font-size: 13px; margin-top: 4px;">
                                @foreach($block['elements'] as $element)
                                    <span>{{ $element['text'] ?? '' }}</span>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
