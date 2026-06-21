@extends('layouts.super')
@section('title', $subject->name)

@push('head')
<style>
  .tw-main main { max-width: none; }
  .row-card { display:flex; align-items:center; gap:15px; padding:14px 16px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; box-shadow:var(--shadow-sm); margin-bottom:12px; }
  .row-card .row-icon { width:48px; height:48px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-family:'Poppins',sans-serif; font-weight:800; font-size:17px; flex-shrink:0; background:linear-gradient(135deg,#FDF4E8,#F0E0C8); color:var(--brand); box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .row-card .row-body { flex:1; min-width:0; }
  .row-card .row-body .t { font-size:15px; font-weight:800; }
  .row-card .row-body .m { font-size:12px; color:var(--text-2); margin-top:3px; }
  @media (max-width: 760px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('super.syllabi') }}">Syllabi</a>
  <span class="sep">/</span>
  <a href="{{ route('super.syllabus.show', $syllabus) }}">{{ $syllabus->name }}</a>
  <span class="sep">/</span>
  <span>{{ $subject->name }}</span>
</div>

<div class="page-head">
  <div style="display:flex;align-items:center;gap:14px;">
    <div style="width:54px;height:54px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:28px;background: {{ $subject->color ?? '#FDF4E8' }}20;color: {{ $subject->color ?? '#C49560' }};">{{ $subject->icon ?? '📘' }}</div>
    <div>
      <div class="title">{{ $subject->name }}</div>
      <div class="sub">{{ $chapters->count() }} chapter{{ $chapters->count() === 1 ? '' : 's' }} · platform-wide</div>
    </div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <div class="section-head"><h2>Chapters</h2></div>
    @if($chapters->isEmpty())
      <div class="card"><p style="color:var(--text-2);">No chapters yet — add one on the right.</p></div>
    @else
      @php
        $palette = [
          ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
          ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
          ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
        ];
      @endphp
      <div class="sx-grid4">
        @foreach($chapters as $i => $c)
          @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
          <a class="ccard" href="{{ route('content.chapter', $c) }}"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📖</div>
              <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">#{{ str_pad($c->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="ctitle">{{ $c->title }}</div>
            <div class="cmeta"><span>📚 {{ $c->lessons_count ?? $c->lessons()->count() }} lessons</span></div>
            <div class="cgo">Open in Content Library →</div>
          </a>
        @endforeach
      </div>
    @endif
    <div style="margin-top:14px;font-size:12px;color:var(--text-2);">
      💡 Open a chapter to manage its lessons in the shared <a href="{{ route('content.library') }}" style="color:var(--primary-dark);font-weight:700;">Content Library</a>.
    </div>
  </div>

  <aside>
    <div class="card card-pad-lg">
      <div class="section-head" style="margin-bottom:14px;"><h2>+ New Chapter</h2></div>
      <form method="POST" action="{{ route('super.syllabus.subject.chapter.store', ['syllabus' => $syllabus, 'subject' => $subject]) }}">
        @csrf
        <div class="input-group">
          <label>TITLE</label>
          <input type="text" name="title" required maxlength="160" placeholder="e.g. Chapter 1: Number Systems"/>
        </div>
        <div class="input-group">
          <label>DESCRIPTION</label>
          <textarea name="description" rows="3" placeholder="Optional"></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Add Chapter</button>
      </form>
    </div>
  </aside>
</div>
@endsection
