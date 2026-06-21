@extends($layout ?? 'layouts.teacher')
@section('title', 'Quiz Builder')

@section('content')
<div class="page-head">
  <div>
    <div class="title">Quiz Builder</div>
    <div class="sub">{{ $quizzes->count() }} quiz{{ $quizzes->count() === 1 ? '' : 'es' }} authored by you</div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <div class="section-head">
      <h2>Your Quizzes</h2>
    </div>
    @if($quizzes->isEmpty())
      <div class="card"><p style="color:var(--text-2);">No quizzes yet — create one on the right.</p></div>
    @else
      <div class="grid grid-list">
        @foreach($quizzes as $q)
          <a class="lesson-row" href="{{ route('content.quiz.edit', $q) }}">
            <div class="type-icon" style="background:linear-gradient(135deg,#FFFBEB,#FDE68A);">✏️</div>
            <div class="body">
              <div class="title">{{ $q->title }}</div>
              <div class="sub">
                {{ $q->subject?->name ?? 'No subject' }}
                @if($q->chapter) · {{ $q->chapter->title }} @endif
                · {{ $q->questions_count }} Q
                · {{ $q->total_marks }} marks
                · {{ $q->is_published ? 'Published' : 'Draft' }}
              </div>
            </div>
            <div class="right">Edit →</div>
          </a>
        @endforeach
      </div>
    @endif
  </div>

  <aside>
    <div class="card card-pad-lg">
      <div class="section-head" style="margin-bottom:14px;">
        <h2>+ New Quiz</h2>
      </div>
      <form method="POST" action="{{ route('content.quiz.store') }}">
        @csrf
        <div class="input-group">
          <label>TITLE</label>
          <input type="text" name="title" required maxlength="160" placeholder="e.g. Chapter 3 - Polynomials"/>
        </div>
        <div class="input-group">
          <label>SUBJECT</label>
          <select name="subject_id">
            <option value="">— None —</option>
            @foreach($subjects as $s)
              <option value="{{ $s->id }}">{{ $s->name }} (G{{ $s->grade ?? '—' }})</option>
            @endforeach
          </select>
        </div>
        <div class="input-group">
          <label>DESCRIPTION</label>
          <textarea name="description" rows="2" placeholder="Optional"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="input-group">
            <label>DURATION (min)</label>
            <input type="number" name="duration_min" required min="1" max="300" value="15"/>
          </div>
          <div class="input-group">
            <label>PASS MARKS</label>
            <input type="number" name="pass_marks" min="0" value="0"/>
          </div>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Create Quiz →</button>
      </form>
    </div>
  </aside>
</div>
@endsection
