@extends($layout ?? 'layouts.teacher')
@section('title', 'Content Library')

@section('content')
<div class="page-head">
  <div>
    <div class="title">Content Library</div>
    <div class="sub">{{ $totals['subjects'] }} subjects · {{ $totals['chapters'] }} chapters · {{ $totals['lessons'] }} lessons · {{ $totals['quizzes'] }} quizzes</div>
  </div>
  <a class="btn btn-primary" href="{{ route('content.quiz.builder') }}">🛠️ Open Quiz Builder</a>
</div>

<div class="grid grid-cards" style="margin-bottom:24px;">
  <div class="stat-cell light card"><div class="label">📘 SUBJECTS</div><div class="value">{{ $totals['subjects'] }}</div></div>
  <div class="stat-cell light card"><div class="label">📚 CHAPTERS</div><div class="value">{{ $totals['chapters'] }}</div></div>
  <div class="stat-cell light card"><div class="label">▶️ LESSONS</div><div class="value">{{ $totals['lessons'] }}</div></div>
  <div class="stat-cell light card"><div class="label">✏️ QUIZZES</div><div class="value">{{ $totals['quizzes'] }}</div></div>
</div>

<div class="section">
  <div class="section-head">
    <h2>Subjects</h2>
  </div>

  @if($subjects->isEmpty())
    <div class="card">
      <p style="color:var(--text-2);">No subjects yet.
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.subjects') }}" style="color:var(--primary-dark);font-weight:700;">Create one →</a>
        @else
          Ask your school admin to add subjects.
        @endif
      </p>
    </div>
  @else
    <div class="grid grid-wide">
      @foreach($subjects as $s)
        <a class="subject-card" href="{{ route('content.subject', $s) }}">
          <div class="icon" style="background: {{ $s->color ?? '#FDF4E8' }}20;color: {{ $s->color ?? '#C49560' }};">{{ $s->icon ?? '📘' }}</div>
          <div>
            <div class="name">{{ $s->name }}</div>
            <div class="meta">GRADE {{ $s->grade ?? '—' }}</div>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="pill">{{ $s->chapters_count }} chapters</span>
            <span class="pill">{{ $s->quizzes_count }} quizzes</span>
          </div>
        </a>
      @endforeach
    </div>
  @endif
</div>
@endsection
