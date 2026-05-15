@props(['label', 'value', 'icon', 'gradient', 'borderColor', 'textColor', 'badgeColor'])

<div style="background: {{ $gradient }}; border-radius: 12px; padding: 18px; border: 1px solid {{ $borderColor }};">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <div>
            <p style="font-size: 10px; font-weight: 700; color: {{ $textColor }}; text-transform: uppercase; letter-spacing: 1px; margin: 0;">{{ $icon }} {{ $label }}</p>
            <p style="font-size: 24px; font-weight: 800; color: {{ $textColor }}; margin: 6px 0;">{{ $value }}</p>
            {{ $slot }}
        </div>
        <div style="width: 36px; height: 36px; background: {{ $badgeColor }}; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;">{{ $icon }}</div>
    </div>
</div>