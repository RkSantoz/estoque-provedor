@props(['label', 'value', 'color' => '#1E293B', 'subtext' => null, 'subcolor' => '#94A3B8'])

<div style="background: var(--color-card); border-radius: var(--radius-card); border: 1px solid var(--color-border); padding: var(--spacing-md) var(--spacing-lg);">
    <p style="font-size: 10px; font-weight: 600; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">{{ $label }}</p>
    <p style="font-size: 20px; font-weight: 700; color: {{ $color }}; margin: var(--spacing-xs) 0; line-height: 1;">{{ $value }}</p>
    @if($subtext)
        <div style="display: flex; align-items: center; gap: var(--spacing-xs);">
            <span style="font-size: 10px; color: {{ $subcolor }};">{{ $subtext }}</span>
        </div>
    @endif
</div>