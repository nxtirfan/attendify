@php
    $size = $size ?? 'md';
    $variant = $variant ?? 'default';
    $name = $name ?? 'Pengguna';
    $resolvedInitials = $initials ?? \App\Models\User::initialsFromName($name);
    $hasPhoto = !empty($src);
    $classes = 'attendify-avatar attendify-avatar--' . $size . ($variant !== 'default' ? ' attendify-avatar--' . $variant : '');
@endphp
<span class="{{ $classes }}">
    @if ($hasPhoto || !empty($keepPreviewImg))
        <img
            @if(!empty($imgId)) id="{{ $imgId }}" @endif
            src="{{ $hasPhoto ? $src : '' }}"
            alt="Foto {{ $name }}"
            class="attendify-avatar__img"
            @if(!empty($lazy)) loading="lazy" @endif
            @if(!$hasPhoto) hidden @endif>
    @endif
    <span
        @if(!empty($fallbackId)) id="{{ $fallbackId }}" @endif
        class="attendify-avatar__initials"
        aria-hidden="true"
        @if($hasPhoto) hidden @endif>{{ $resolvedInitials }}</span>
</span>
