@props(['icon' => 'paw', 'title' => 'Belum ada data', 'text' => null])
<div class="empty">
  <div class="big">
    @if (preg_match('/^[a-z0-9-]+$/', (string) $icon))
      <x-icon :name="$icon" :size="36" />
    @else
      {{ $icon }}
    @endif
  </div>
  <p class="b" style="margin:6px 0 2px;color:var(--tx)">{{ $title }}</p>
  @if($text)<p class="sm" style="margin:0">{{ $text }}</p>@endif
  {{ $slot }}
</div>
