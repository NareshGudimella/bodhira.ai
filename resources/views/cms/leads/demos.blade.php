@extends('layouts.cms')
@section('title', 'Demo requests')
@section('sub', 'Book-a-Demo registrations from the public site')

@section('actions')
  <a href="{{ route('cms.demos.export', ['type' => $type]) }}" class="btn btn-ghost"><i class="fa-solid fa-file-csv"></i> Export {{ ucfirst($type) }}</a>
@endsection

@section('content')
{{-- School / Student tabs --}}
<div class="flex items-center gap-2 mb-5">
  @foreach(['school' => ['fa-school', 'Schools'], 'student' => ['fa-user-graduate', 'Students']] as $v => $meta)
    <a href="{{ route('cms.demos.index', ['type' => $v]) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $type === $v ? 'bg-brand-600 text-white shadow-[0_10px_22px_-10px_rgba(99,102,241,.75)]' : 'bg-white border border-[#E6E2F0] text-slate-600 hover:bg-[#F7F8FC]' }}">
      <i class="fa-solid {{ $meta[0] }}"></i> {{ $meta[1] }}
      <span class="ml-1 px-2 py-0.5 rounded-full text-xs {{ $type === $v ? 'bg-white/20' : 'bg-slate-100 text-slate-500' }}">{{ $counts[$v] }}</span>
    </a>
  @endforeach
</div>

{{-- Status filter --}}
<div class="flex items-center gap-2 mb-4 flex-wrap">
  @foreach(['' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'scheduled' => 'Scheduled', 'closed' => 'Closed'] as $v => $l)
    <a href="{{ route('cms.demos.index', array_filter(['type' => $type, 'status' => $v])) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium {{ request('status', '') === $v ? 'bg-ink-900 text-white' : 'bg-white border border-[#E6DED3] text-slate-600 hover:bg-[#FBF7F1]' }}">{{ $l }}</a>
  @endforeach
</div>

<div class="space-y-3" x-data="{ open: null }">
  @forelse($demos as $d)
    <div class="cms-card">
      <div class="flex items-center gap-3 p-4 cursor-pointer" @click="open = open === {{ $d->id }} ? null : {{ $d->id }}">
        <span class="grid place-items-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 shrink-0">
          <i class="fa-solid {{ $d->isSchool() ? 'fa-school' : 'fa-user-graduate' }}"></i>
        </span>
        <div class="min-w-0 flex-1">
          <div class="font-medium text-ink-900 truncate">
            {{ $d->isSchool() ? ($d->organization ?: $d->name) : $d->name }}
            <span class="text-slate-400 font-normal text-sm">· {{ $d->email }}</span>
          </div>
          <div class="text-sm text-slate-500 truncate">
            @if($d->isSchool())
              {{ collect([$d->name && $d->designation ? $d->name.' ('.$d->designation.')' : $d->name, $d->student_count ? $d->student_count.' students' : null, $d->city])->filter()->implode(' · ') }}
            @else
              {{ collect([$d->grade, $d->organization, $d->city])->filter()->implode(' · ') }}
            @endif
          </div>
        </div>
        <span class="pill {{ $d->status === 'new' ? 'pill-draft' : 'pill-off' }} shrink-0">{{ $d->status }}</span>
        <span class="text-xs text-slate-400 shrink-0 hidden sm:block">{{ $d->created_at->diffForHumans() }}</span>
      </div>
      <div x-show="open === {{ $d->id }}" x-cloak class="border-t border-[#F1ECE4] p-4 bg-[#FCFAF7]">
        <div class="grid sm:grid-cols-2 gap-x-6 gap-y-1.5 text-sm text-slate-700 mb-4">
          <p><span class="text-slate-400 w-28 inline-block">Contact</span> {{ $d->name }}</p>
          <p><span class="text-slate-400 w-28 inline-block">Email</span> {{ $d->email }}</p>
          <p><span class="text-slate-400 w-28 inline-block">Phone</span> {{ $d->phone }}</p>
          @if($d->city)<p><span class="text-slate-400 w-28 inline-block">City</span> {{ $d->city }}</p>@endif
          @if($d->board)<p><span class="text-slate-400 w-28 inline-block">Board</span> {{ $d->board }}</p>@endif
          @if($d->isSchool())
            @if($d->organization)<p><span class="text-slate-400 w-28 inline-block">Institution</span> {{ $d->organization }}</p>@endif
            @if($d->designation)<p><span class="text-slate-400 w-28 inline-block">Designation</span> {{ $d->designation }}</p>@endif
            @if($d->student_count)<p><span class="text-slate-400 w-28 inline-block">Students</span> {{ $d->student_count }}</p>@endif
          @else
            @if($d->grade)<p><span class="text-slate-400 w-28 inline-block">Class</span> {{ $d->grade }}</p>@endif
            @if($d->organization)<p><span class="text-slate-400 w-28 inline-block">Current school</span> {{ $d->organization }}</p>@endif
          @endif
        </div>
        @if($d->message)<p class="text-sm text-slate-700 whitespace-pre-line mb-4 border-l-2 border-[#E6DED3] pl-3">{{ $d->message }}</p>@endif
        <div class="flex items-center gap-2 flex-wrap">
          <a href="mailto:{{ $d->email }}" class="btn btn-ghost !py-1.5"><i class="fa-solid fa-reply"></i> Email</a>
          <a href="tel:{{ $d->phone }}" class="btn btn-ghost !py-1.5"><i class="fa-solid fa-phone"></i> Call</a>
          <form method="POST" action="{{ route('cms.demos.status', $d) }}" class="flex items-center gap-2">@csrf @method('PATCH')
            <select name="status" class="inp !py-1.5 text-sm max-w-[150px]" onchange="this.form.submit()">
              @foreach(['new','contacted','scheduled','closed'] as $st)<option value="{{ $st }}" @selected($d->status === $st)>{{ ucfirst($st) }}</option>@endforeach
            </select>
          </form>
          <form method="POST" action="{{ route('cms.demos.destroy', $d) }}" onsubmit="return confirm('Delete this demo request?')" class="ml-auto">@csrf @method('DELETE')
            <button class="btn btn-danger !py-1.5"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="cms-card p-12 text-center text-slate-500">
      <i class="fa-solid {{ $type === 'school' ? 'fa-school' : 'fa-user-graduate' }} text-2xl text-slate-300 mb-2 block"></i>
      No {{ $type }} demo requests yet.
    </div>
  @endforelse
</div>
<div class="mt-4">{{ $demos->links() }}</div>
@endsection
