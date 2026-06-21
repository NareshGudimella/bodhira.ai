@extends('layouts.cms')
@section('title', 'Menus')
@section('sub', 'Header and footer navigation')

@section('content')
<div class="flex items-center gap-2 mb-5">
  @foreach($menus as $menu)
    <a href="{{ route('cms.menus.index', ['menu' => $menu->key]) }}"
       class="px-3.5 py-1.5 rounded-full text-sm font-medium {{ $active && $active->id === $menu->id ? 'bg-brand-600 text-white' : 'bg-white border border-[#E6DED3] text-slate-600 hover:bg-[#FBF7F1]' }}">{{ $menu->name }}</a>
  @endforeach
</div>

@if($active)
<div class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">
  <div class="cms-card overflow-hidden">
    @if($items->isEmpty())
      <div class="p-12 text-center text-slate-500"><i class="fa-solid fa-bars text-2xl text-slate-300 mb-2 block"></i> No items in this menu yet.</div>
    @else
      <table class="cms-tbl">
        <thead><tr><th>Label</th><th>URL</th><th>Visible</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          @foreach($items as $item)
            <tr>
              <td class="font-medium text-ink-900">@if($item->icon)<i class="fa-solid {{ $item->icon }} text-brand-600 mr-1.5"></i>@endif{{ $item->label }}</td>
              <td><code class="text-xs text-slate-500">{{ $item->url }}</code></td>
              <td><span class="pill {{ $item->is_active ? 'pill-on' : 'pill-off' }}">{{ $item->is_active ? 'Yes' : 'No' }}</span></td>
              <td>
                <div class="flex items-center justify-end gap-1.5">
                  <form method="POST" action="{{ route('cms.menus.items.destroy', $item) }}" onsubmit="return confirm('Remove this item?')">@csrf @method('DELETE')
                    <button class="btn btn-danger !px-2.5 !py-1.5"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
            @foreach($item->children as $child)
              <tr>
                <td class="pl-10 text-slate-600"><i class="fa-solid fa-turn-up fa-rotate-90 text-slate-300 mr-1.5"></i>{{ $child->label }}</td>
                <td><code class="text-xs text-slate-500">{{ $child->url }}</code></td>
                <td><span class="pill {{ $child->is_active ? 'pill-on' : 'pill-off' }}">{{ $child->is_active ? 'Yes' : 'No' }}</span></td>
                <td>
                  <div class="flex items-center justify-end">
                    <form method="POST" action="{{ route('cms.menus.items.destroy', $child) }}" onsubmit="return confirm('Remove this item?')">@csrf @method('DELETE')
                      <button class="btn btn-danger !px-2.5 !py-1.5"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  <div class="cms-card p-5 lg:sticky lg:top-24">
    <h2 class="font-display font-bold text-ink-900 mb-4 flex items-center gap-2"><i class="fa-solid fa-plus text-brand-600"></i> Add item</h2>
    <form method="POST" action="{{ route('cms.menus.items.store', $active) }}" class="space-y-3">
      @csrf
      <div><label class="lbl">Label</label><input type="text" name="label" class="inp" required></div>
      <div><label class="lbl">URL</label><input type="text" name="url" class="inp" placeholder="/about or https://…" required></div>
      <div><label class="lbl">Icon (optional)</label><input type="text" name="icon" class="inp" placeholder="fa-house"></div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="lbl">Opens in</label>
          <select name="target" class="inp"><option value="_self">Same tab</option><option value="_blank">New tab</option></select>
        </div>
        <div>
          <label class="lbl">Parent</label>
          <select name="parent_id" class="inp">
            <option value="">Top level</option>
            @foreach($items as $item)<option value="{{ $item->id }}">{{ $item->label }}</option>@endforeach
          </select>
        </div>
      </div>
      <label class="inline-flex items-center gap-2.5 cursor-pointer">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-brand-600">
        <span class="text-sm text-slate-600">Visible</span>
      </label>
      <button class="btn btn-primary w-full justify-center"><i class="fa-solid fa-plus"></i> Add to menu</button>
    </form>
  </div>
</div>
@else
  <div class="cms-card p-12 text-center text-slate-500">No menus configured. Run the CMS seeder to create the header and footer menus.</div>
@endif
@endsection
