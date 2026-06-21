@extends('layouts.cms')
@section('title', 'Dashboard')
@section('sub', 'Your marketing site at a glance')

@section('actions')
  <a href="{{ route('cms.posts.create') }}" class="btn btn-ghost"><i class="fa-solid fa-pen-nib"></i> New post</a>
  <a href="{{ route('cms.pages.index') }}" class="btn btn-primary"><i class="fa-solid fa-file-lines"></i> Manage pages</a>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  @foreach($stats as $i => $s)
    <a href="{{ $s['href'] }}" class="cms-card p-5 reveal hover:-translate-y-0.5 transition" style="animation-delay: {{ $i*60 }}ms">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-3xl font-display font-extrabold text-ink-900">{{ $s['value'] }}</div>
          <div class="text-sm text-slate-500 mt-0.5">{{ $s['label'] }}</div>
        </div>
        <span class="grid place-items-center w-11 h-11 rounded-xl bg-brand-50 text-brand-600"><i class="fa-solid {{ $s['icon'] }}"></i></span>
      </div>
    </a>
  @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-5">
  <div class="lg:col-span-2 cms-card p-5">
    <div class="flex items-center justify-between mb-3">
      <h2 class="font-display font-bold text-ink-900">Recent messages</h2>
      <a href="{{ route('cms.contacts.index') }}" class="text-sm text-brand-600 hover:underline">View all</a>
    </div>
    @forelse($recentMessages as $m)
      <div class="flex items-center gap-3 py-2.5 border-b border-[#F3EEE7] last:border-0">
        <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-50 text-brand-600 text-sm font-semibold">{{ strtoupper(substr($m->name,0,1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="text-sm font-medium text-ink-900 truncate">{{ $m->name }} <span class="text-slate-400 font-normal">· {{ $m->email }}</span></div>
          <div class="text-xs text-slate-500 truncate">{{ \Illuminate\Support\Str::limit($m->message ?: $m->subject, 70) }}</div>
        </div>
        <span class="pill {{ $m->status === 'new' ? 'pill-draft' : 'pill-off' }}">{{ $m->status }}</span>
      </div>
    @empty
      <p class="text-sm text-slate-400 py-6 text-center">No messages yet.</p>
    @endforelse
  </div>

  <div class="space-y-5">
    <div class="cms-card p-5">
      <h2 class="font-display font-bold text-ink-900 mb-3">Content library</h2>
      <div class="space-y-2">
        @foreach($content as $c)
          <a href="{{ $c['href'] }}" class="flex items-center justify-between py-2 px-3 rounded-xl hover:bg-[#FBF7F1] transition">
            <span class="text-sm text-slate-600">{{ $c['label'] }}</span>
            <span class="font-display font-bold text-ink-900">{{ $c['value'] }}</span>
          </a>
        @endforeach
      </div>
    </div>
    <div class="cms-card p-5">
      <h2 class="font-display font-bold text-ink-900 mb-3">Latest posts</h2>
      @forelse($recentPosts as $p)
        <a href="{{ route('cms.posts.edit', $p) }}" class="block py-2 border-b border-[#F3EEE7] last:border-0">
          <div class="text-sm font-medium text-ink-900 truncate">{{ $p->title }}</div>
          <div class="text-xs text-slate-400">{{ $p->category?->name ?? 'Uncategorised' }} · <span class="pill {{ $p->status === 'published' ? 'pill-pub' : 'pill-draft' }}">{{ $p->status }}</span></div>
        </a>
      @empty
        <p class="text-sm text-slate-400 py-6 text-center">No posts yet.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
