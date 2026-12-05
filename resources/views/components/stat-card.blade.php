
@props([
    'label',
    'value',
    'icon',
    'color' => 'primary',
])

<div class="card card-stat border-0 shadow-sm h-100">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <div class="text-body-secondary small">
                {{ $label }}
            </div>

            <div class="fs-3 fw-semibold">
                {{ $value }}
            </div>
        </div>

        <i class="bi bi-{{ $icon }} stat-icon text-{{ $color }}"></i>
    </div>
</div>
