{{-- One editable image tile. Expects $img (object from SiteImageController::describe). --}}
<div class="cms-card overflow-hidden group">
  <div class="aspect-square bg-[#FBF7F1] relative grid place-items-center p-2"
       style="background-image:linear-gradient(45deg,#f1ece4 25%,transparent 25%),linear-gradient(-45deg,#f1ece4 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#f1ece4 75%),linear-gradient(-45deg,transparent 75%,#f1ece4 75%);background-size:16px 16px;background-position:0 0,0 8px,8px -8px,-8px 0;">
    <img src="{{ $img->url }}" alt="{{ $img->name }}" class="max-w-full max-h-full object-contain" loading="lazy">
    @if($img->has_backup)
      <span class="absolute top-2 left-2 pill pill-draft text-[10px]" title="This image has been replaced"><i class="fa-solid fa-pen text-[8px]"></i> edited</span>
    @endif
    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition grid place-items-center">
      <button type="button" @click="open = open === '{{ $img->rel }}' ? null : '{{ $img->rel }}'" class="btn btn-ghost !py-1.5"><i class="fa-solid fa-arrows-rotate"></i> Replace</button>
    </div>
  </div>
  <div class="p-2.5">
    <div class="text-xs font-semibold text-ink-900 truncate" title="{{ $img->rel }}">{{ $img->label ?? $img->name }}</div>
    <div class="text-[10px] mt-0.5 leading-tight font-bold text-brand-700">{{ $img->width ? 'Best size: '.$img->width.'×'.$img->height.' px' : 'Vector (SVG)' }}</div>
    <div class="text-[10px] text-slate-400">{{ strtoupper(pathinfo($img->name, PATHINFO_EXTENSION)) }} · {{ number_format($img->size/1024) }} KB current</div>
  </div>
  <div x-show="open === '{{ $img->rel }}'" x-cloak class="p-3 border-t border-[#F1ECE4] bg-[#FCFAF7] space-y-2">
    <form method="POST" action="{{ route('cms.images.replace') }}" enctype="multipart/form-data" class="space-y-2"
          x-data="{ preview:null, name:null }">
      @csrf
      <input type="hidden" name="path" value="{{ $img->rel }}">
      <input type="file" name="image" accept="image/*" required class="inp !py-1.5 text-xs"
             @change="const f=$event.target.files[0]; name=f?f.name:null; if(f){const r=new FileReader(); r.onload=e=>preview=e.target.result; r.readAsDataURL(f);} else { preview=null; }">
      {{-- Live preview of the picked file (before/after comparison) --}}
      <div x-show="preview" x-cloak class="grid grid-cols-2 gap-2 pt-1">
        <div>
          <div class="text-[9px] uppercase tracking-wide text-slate-400 mb-1">Current</div>
          <div class="aspect-square rounded-lg border border-[#ECE6DE] bg-white grid place-items-center overflow-hidden"><img src="{{ $img->url }}" class="max-w-full max-h-full object-contain"></div>
        </div>
        <div>
          <div class="text-[9px] uppercase tracking-wide text-brand-600 mb-1">New (preview)</div>
          <div class="aspect-square rounded-lg border border-brand-200 bg-white grid place-items-center overflow-hidden"><img :src="preview" class="max-w-full max-h-full object-contain"></div>
        </div>
      </div>
      <p class="text-[10px] text-slate-500">Recommended: <b class="text-brand-700">{{ $img->width ? $img->width.'×'.$img->height.' px' : 'same shape' }} · {{ strtoupper(pathinfo($img->name, PATHINFO_EXTENSION)) }}</b> — match this size for a perfect fit. Replaces instantly across the site.</p>
      <button class="btn btn-primary w-full justify-center !py-1.5 text-xs"><i class="fa-solid fa-upload"></i> Upload &amp; replace</button>
    </form>
    @if($img->has_backup)
      <form method="POST" action="{{ route('cms.images.restore') }}" onsubmit="return confirm('Restore the original image?')">
        @csrf
        <input type="hidden" name="path" value="{{ $img->rel }}">
        <button class="btn btn-ghost w-full justify-center !py-1.5 text-xs"><i class="fa-solid fa-rotate-left"></i> Restore original</button>
      </form>
    @endif
  </div>
</div>
