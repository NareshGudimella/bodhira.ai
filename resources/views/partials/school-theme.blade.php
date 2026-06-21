@php
    /** Per-school theme — overrides the brand defaults in app-web/styles.css. */
    $u = auth()->user();
    $theme = $u?->school?->settings['theme'] ?? null;
@endphp
@if($theme)
<style>
  :root {
    @if(! empty($theme['primary']))       --primary:        {{ $theme['primary'] }};        @endif
    @if(! empty($theme['primary_dark']))  --primary-dark:   {{ $theme['primary_dark'] }};   @endif
    @if(! empty($theme['primary_light'])) --primary-light:  {{ $theme['primary_light'] }};  @endif
    @if(! empty($theme['brand']))         --brand:          {{ $theme['brand'] }};          @endif
    @if(! empty($theme['brand_mid']))     --brand-mid:      {{ $theme['brand_mid'] }};      @endif
    @if(! empty($theme['brand_lift']))    --brand-lift:     {{ $theme['brand_lift'] }};     @endif
    @if(! empty($theme['accent']))        --accent:         {{ $theme['accent'] }};         @endif
  }
  /* Sidebar gradient — recompose from the new brand stops so the chrome flips. */
  .sidebar {
    background: linear-gradient(180deg,
      {{ $theme['brand'] ?? '#1A0A0C' }} 0%,
      {{ $theme['brand_mid'] ?? '#2A0E13' }} 50%,
      {{ $theme['brand_lift'] ?? '#3D1520' }} 100%);
  }

  /* Tailwind admin shell — override the hardcoded slate sidebar + brand swatches */
  aside.bg-slate-900 {
    background: linear-gradient(180deg,
      {{ $theme['brand'] ?? '#0F172A' }} 0%,
      {{ $theme['brand_mid'] ?? '#1E293B' }} 70%,
      {{ $theme['brand_lift'] ?? '#334155' }} 100%) !important;
  }
  /* Brand swatch (the "B" mark) in the Tailwind sidebar */
  aside .bg-gradient-to-br.from-brand-500 {
    background: linear-gradient(135deg, {{ $theme['primary'] ?? '#C49560' }}, {{ $theme['primary_dark'] ?? '#A87840' }}) !important;
  }
  /* Active nav link tint */
  aside a.bg-brand-500\/10 {
    background-color: {{ $theme['primary'] ?? '#C49560' }}1A !important;  /* 10% opacity */
    color: {{ $theme['primary'] ?? '#C49560' }} !important;
    box-shadow: inset 0 0 0 1px {{ $theme['primary'] ?? '#C49560' }}33 !important;
  }
  /* Hero gradient on admin dashboard */
  .from-slate-900.via-brand-700.to-brand-600 {
    background-image: linear-gradient(135deg,
      {{ $theme['brand'] ?? '#0F172A' }},
      {{ $theme['brand_mid'] ?? '#A87840' }},
      {{ $theme['primary'] ?? '#C49560' }}) !important;
  }
</style>
@endif
