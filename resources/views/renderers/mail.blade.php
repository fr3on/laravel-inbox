<div style="background: white; border: 0.5px solid var(--border); border-radius: 8px; max-width: 600px; margin: 0 auto; overflow: hidden; color: #1a1a18; font-family: sans-serif;">
    <div style="padding: 20px 30px; border-bottom: 0.5px solid #eee; background: #fcfcfc;">
        <div style="font-size: 14px; color: #888; margin-bottom: 4px;">Subject</div>
        <div style="font-size: 16px; font-weight: 600;">{{ $subject }}</div>
    </div>
    
    <div style="padding: 40px 30px;">
        @if($greeting)
            <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 20px;">{{ $greeting }}</h2>
        @endif

        @foreach($introLines as $line)
            <p style="font-size: 15px; line-height: 1.6; margin-bottom: 15px;">{{ $line }}</p>
        @endforeach

        @if($actionUrl)
            <div style="margin: 30px 0; text-align: center;">
                <a href="{{ $actionUrl }}" style="display: inline-block; padding: 12px 24px; background: {{ $level === 'error' ? '#e24b4a' : '#185fa5' }}; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 15px;">
                    {{ $actionText }}
                </a>
            </div>
        @endif

        @foreach($outroLines as $line)
            <p style="font-size: 15px; line-height: 1.6; margin-bottom: 15px;">{{ $line }}</p>
        @endforeach
        
        <p style="font-size: 15px; line-height: 1.6; margin-top: 30px;">
            Regards,<br>
            {{ config('app.name') }}
        </p>
    </div>
</div>
