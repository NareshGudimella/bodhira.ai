@extends('layouts.cms')
@section('title', 'Contact messages')
@section('sub', 'Enquiries submitted from the public site')

@section('actions')
  <a href="{{ route('cms.contacts.export') }}" class="btn btn-ghost"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
@endsection

@section('content')
<div class="flex items-center gap-2 mb-4">
  @foreach(['' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $v => $l)
    <a href="{{ route('cms.contacts.index', array_filter(['status' => $v])) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium {{ request('status', '') === $v ? 'bg-brand-600 text-white' : 'bg-white border border-[#E6DED3] text-slate-600 hover:bg-[#FBF7F1]' }}">{{ $l }}</a>
  @endforeach
</div>

<div class="space-y-3" x-data="{ open: null }">
  @forelse($messages as $m)
    <div class="cms-card">
      <div class="flex items-center gap-3 p-4 cursor-pointer" @click="open = open === {{ $m->id }} ? null : {{ $m->id }}">
        <span class="grid place-items-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-semibold shrink-0">{{ strtoupper(substr($m->name,0,1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="font-medium text-ink-900 truncate">{{ $m->name }} <span class="text-slate-400 font-normal text-sm">· {{ $m->email }}</span></div>
          <div class="text-sm text-slate-500 truncate">{{ $m->subject ?: \Illuminate\Support\Str::limit($m->message, 80) }}</div>
        </div>
        <span class="pill {{ $m->status === 'new' ? 'pill-draft' : 'pill-off' }} shrink-0">{{ $m->status }}</span>
        <span class="text-xs text-slate-400 shrink-0 hidden sm:block">{{ $m->created_at->diffForHumans() }}</span>
      </div>
      <div x-show="open === {{ $m->id }}" x-cloak class="border-t border-[#F1ECE4] p-4 bg-[#FCFAF7]">
        @if($m->phone)<p class="text-sm text-slate-600 mb-1"><i class="fa-solid fa-phone text-slate-400 w-4"></i> {{ $m->phone }}</p>@endif
        <p class="text-sm text-slate-700 whitespace-pre-line mb-4">{{ $m->message }}</p>
        <div class="flex items-center gap-2 flex-wrap">
          <a href="mailto:{{ $m->email }}" class="btn btn-ghost !py-1.5"><i class="fa-solid fa-reply"></i> Reply</a>
          <form method="POST" action="{{ route('cms.contacts.status', $m) }}" class="flex items-center gap-2">@csrf @method('PATCH')
            <select name="status" class="inp !py-1.5 text-sm max-w-[140px]" onchange="this.form.submit()">
              @foreach(['new','read','replied','archived'] as $st)<option value="{{ $st }}" @selected($m->status === $st)>{{ ucfirst($st) }}</option>@endforeach
            </select>
          </form>
          <form method="POST" action="{{ route('cms.contacts.destroy', $m) }}" onsubmit="return confirm('Delete this message?')" class="ml-auto">@csrf @method('DELETE')
            <button class="btn btn-danger !py-1.5"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="cms-card p-12 text-center text-slate-500"><i class="fa-solid fa-inbox text-2xl text-slate-300 mb-2 block"></i> No messages yet.</div>
  @endforelse
</div>
<div class="mt-4">{{ $messages->links() }}</div>
@endsection
