{{-- Shared section field set, used by both "add" and inline "edit" forms. --}}
@php $s = $section; @endphp
<div>
  <label class="lbl">Section type</label>
  <select name="type" class="inp">
    @foreach($sectionTypes as $value => $label)
      <option value="{{ $value }}" @selected(old('type', $s->type ?? 'rich_text') === $value)>{{ $label }}</option>
    @endforeach
  </select>
</div>
<div class="grid grid-cols-2 gap-3">
  <div>
    <label class="lbl">Eyebrow</label>
    <input type="text" name="eyebrow" value="{{ old('eyebrow', $s->eyebrow ?? '') }}" class="inp" placeholder="small label">
  </div>
  <div>
    <label class="lbl">Anchor key</label>
    <input type="text" name="key" value="{{ old('key', $s->key ?? '') }}" class="inp" placeholder="optional #id">
  </div>
</div>
<div>
  <label class="lbl">Heading</label>
  <input type="text" name="heading" value="{{ old('heading', $s->heading ?? '') }}" class="inp">
</div>
<div>
  <label class="lbl">Subheading</label>
  <textarea name="subheading" rows="2" class="inp">{{ old('subheading', $s->subheading ?? '') }}</textarea>
</div>
<div>
  <label class="lbl">Body (HTML)</label>
  <textarea name="body" rows="3" class="inp font-mono text-sm">{{ old('body', $s->body ?? '') }}</textarea>
</div>
<div>
  <label class="lbl">Media</label>
  <div class="flex items-center gap-3">
    <div class="w-14 h-14 rounded-lg border border-[#E2D9CD] bg-white grid place-items-center overflow-hidden shrink-0">
      @if($s->media_url ?? false)<img src="{{ $s->media_url }}" class="w-full h-full object-cover" alt="">@else<i class="fa-solid fa-image text-slate-300"></i>@endif
    </div>
    <div class="flex-1 space-y-1.5">
      <input type="file" name="media_file" accept="image/*" class="inp !py-1.5 text-xs">
      <input type="text" name="media_url" value="{{ old('media_url', $s->media_url ?? '') }}" class="inp text-xs" placeholder="…or image URL">
    </div>
  </div>
</div>
<div>
  <label class="lbl">Advanced data (JSON)</label>
  <textarea name="data" rows="4" class="inp font-mono text-xs" placeholder='{"items":[...], "primary_cta":{"label":"Get started","url":"/register/student"}}'>{{ old('data', isset($s) && $s->data ? json_encode($s->data, JSON_PRETTY_PRINT) : '') }}</textarea>
  <p class="text-xs text-slate-400 mt-1">Buttons, repeated items, and type-specific options. Leave blank if unused.</p>
</div>
<label class="inline-flex items-center gap-2.5 cursor-pointer">
  <input type="hidden" name="is_active" value="0">
  <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $s->is_active ?? true)) class="w-4 h-4 accent-brand-600">
  <span class="text-sm text-slate-600">Visible on the site</span>
</label>
