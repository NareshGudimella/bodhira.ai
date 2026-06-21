@extends('layouts.cms')
@section('title', $labels[1])
@section('sub', 'Manage your '.strtolower($labels[1]).' — drag-free ordering via the sort field.')

@section('actions')
  <a href="{{ route($routeBase.'.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New {{ strtolower($labels[0]) }}</a>
@endsection

@section('content')
@php $cols = collect($fields)->where('col', true); @endphp
<div class="cms-card overflow-hidden">
  @if($rows->isEmpty())
    <div class="p-14 text-center">
      <div class="mx-auto w-14 h-14 rounded-2xl bg-brand-50 grid place-items-center text-brand-600 text-xl mb-3"><i class="fa-solid fa-box-open"></i></div>
      <p class="font-semibold text-ink-900">No {{ strtolower($labels[1]) }} yet</p>
      <p class="text-sm text-slate-500 mb-4">Create your first one to see it on the site.</p>
      <a href="{{ route($routeBase.'.create') }}" class="btn btn-primary mx-auto w-max"><i class="fa-solid fa-plus"></i> New {{ strtolower($labels[0]) }}</a>
    </div>
  @else
    <table class="cms-tbl">
      <thead><tr>
        @foreach($cols as $f)<th>{{ $f['label'] }}</th>@endforeach
        <th class="text-right">Actions</th>
      </tr></thead>
      <tbody>
        @foreach($rows as $row)
          <tr>
            @foreach($cols as $f)
              <td>
                @php $val = $row->{$f['name']}; $type = $f['type'] ?? 'text'; @endphp
                @if($type === 'boolean')
                  <span class="pill {{ $val ? 'pill-on' : 'pill-off' }}">{{ $val ? 'Yes' : 'No' }}</span>
                @elseif($type === 'image')
                  @if($val)<img src="{{ $val }}" class="w-10 h-10 rounded-lg object-cover border border-[#ECE6DE]" alt="">@else<span class="text-slate-400">—</span>@endif
                @elseif($f['name'] === 'icon' && $val)
                  <i class="fa-solid {{ $val }} text-brand-600"></i> <span class="text-xs text-slate-500">{{ $val }}</span>
                @else
                  <span class="line-clamp-1">{{ \Illuminate\Support\Str::limit((string) $val, 60) ?: '—' }}</span>
                @endif
              </td>
            @endforeach
            <td>
              <div class="flex items-center justify-end gap-1.5">
                @if($toggleable)
                  <form method="POST" action="{{ route($routeBase.'.toggle', $row->id) }}">@csrf
                    <button class="btn btn-ghost !px-2.5 !py-1.5" title="Toggle visibility"><i class="fa-solid {{ $row->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i></button>
                  </form>
                @endif
                <a href="{{ route($routeBase.'.edit', $row->id) }}" class="btn btn-ghost !px-2.5 !py-1.5" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="{{ route($routeBase.'.destroy', $row->id) }}" onsubmit="return confirm('Delete this {{ strtolower($labels[0]) }}?')">@csrf @method('DELETE')
                  <button class="btn btn-danger !px-2.5 !py-1.5" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
