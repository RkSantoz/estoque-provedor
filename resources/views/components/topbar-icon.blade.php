<div class="topbar-icon">
    {{ $slot }}
</div>

<div class="topbar">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div class="topbar-icon">{{ $icon }}</div>
        <div>
            <h2>{{ $title }}</h2>
            <p>{{ $subtitle }}</p>
        </div>
    </div>
    <div>
        {{ $actions ?? '' }}
    </div>
</div>