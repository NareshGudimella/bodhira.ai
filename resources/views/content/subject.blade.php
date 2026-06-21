@extends($layout ?? 'layouts.teacher')
@section('title', $subject->name)

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('content.library') }}">Content Library</a>
  <span class="sep">/</span>
  <span>{{ $subject->name }}</span>
</div>

<div class="page-head">
  <div style="display:flex;align-items:center;gap:16px;">
    <div style="width:54px;height:54px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:28px;background: {{ $subject->color ?? '#FDF4E8' }}20;color: {{ $subject->color ?? '#C49560' }};">{{ $subject->icon ?? '📘' }}</div>
    <div>
      <div class="title">{{ $subject->name }}</div>
      <div class="sub">{{ $chapters->count() }} chapter{{ $chapters->count() === 1 ? '' : 's' }} · Grade {{ $subject->grade ?? '—' }}</div>
    </div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <div class="section-head">
      <h2>Chapters</h2>
    </div>

    @if($chapters->isEmpty())
      <div class="card"><p style="color:var(--text-2);">No chapters yet — add the first one on the right.</p></div>
    @else
      <div class="grid grid-list">
        @foreach($chapters as $i => $c)
          <div class="lesson-row">
            <div class="type-icon" style="background:linear-gradient(135deg,#FDF4E8,#F0E0C8);color:var(--brand);font-weight:800;">{{ str_pad($c->sort_order, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="body">
              <div class="title">{{ $c->title }}</div>
              <div class="sub">{{ $c->lessons_count }} lesson{{ $c->lessons_count === 1 ? '' : 's' }} · {{ $c->is_published ? 'Published' : 'Draft' }}</div>
            </div>
            <div style="display:flex;gap:6px;">
              <a class="btn btn-sm btn-primary" href="{{ route('content.chapter', $c) }}">Open</a>
              <form method="POST" action="{{ route('content.chapter.delete', $c) }}" onsubmit="return confirm('Delete this chapter and all its lessons?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">×</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <aside>
    <div class="card card-pad-lg">
      <div class="section-head" style="margin-bottom:14px;">
        <h2>+ New Chapter</h2>
      </div>
      <form method="POST" action="{{ route('content.chapter.store', $subject) }}">
        @csrf
        <div class="input-group">
          <label>TITLE</label>
          <input type="text" name="title" required maxlength="160" placeholder="e.g. Chapter 4: Linear Equations"/>
        </div>
        <div class="input-group">
          <label>DESCRIPTION</label>
          <textarea name="description" rows="3" placeholder="Optional"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="input-group">
            <label>ORDER</label>
            <input type="number" name="sort_order" min="0" max="999" value="{{ ($chapters->max('sort_order') ?? 0) + 1 }}"/>
          </div>
          <div class="input-group">
            <label>STATUS</label>
            <select name="is_published">
              <option value="1">Published</option>
              <option value="0">Draft</option>
            </select>
          </div>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Add Chapter</button>
      </form>
    </div>
  </aside>
</div>
@endsection
