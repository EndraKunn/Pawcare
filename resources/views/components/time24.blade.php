@props(['name', 'value' => null, 'step' => 30, 'allowEmpty' => false, 'emptyLabel' => '-', 'disabled' => false, 'required' => false])
@php
  $raw = $value ? substr((string) $value, 0, 5) : '';
  $stepMin = max(5, (int) $step);
  $slots = [];
  for ($m = 0; $m < 1440; $m += $stepMin) {
    $slots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
  }
  if ($raw !== '' && preg_match('/^\d{2}:\d{2}$/', $raw) && ! in_array($raw, $slots, true)) {
    $slots[] = $raw;
    sort($slots);
  }
@endphp
<select name="{{ $name }}" @disabled($disabled) @if($required) required @endif {{ $attributes }}>
  @if ($allowEmpty)
    <option value="" @selected($raw === '')>{{ $emptyLabel }}</option>
  @endif
  @foreach ($slots as $slotTime)
    <option value="{{ $slotTime }}" @selected($raw === $slotTime)>{{ $slotTime }}</option>
  @endforeach
</select>
