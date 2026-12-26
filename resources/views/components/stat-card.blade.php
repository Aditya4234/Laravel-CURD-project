@props(['icon', 'label', 'value', 'color' => 'primary'])

<div {{ $attributes->merge(['class' => 'pm-stat-card']) }}>
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <div class="pm-stat-value">{{ $value }}</div>
            <div class="pm-stat-label">{{ $label }}</div>
        </div>
        <div class="pm-stat-icon bg-{{ $color }}-subtle text-{{ $color }}">
            <i class="fa-solid {{ $icon }}"></i>
        </div>
    </div>
</div>
