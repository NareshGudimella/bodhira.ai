@extends($layout ?? 'layouts.teacher')
@section('title', 'Edit · ' . $quiz->title)

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('content.quiz.builder') }}">Quiz Builder</a>
  <span class="sep">/</span>
  <span>{{ $quiz->title }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">{{ $quiz->title }}</div>
    <div class="sub">{{ $quiz->questions->count() }} questions · {{ $quiz->total_marks }} total marks · {{ $quiz->is_published ? 'Published' : 'Draft' }}</div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <form method="POST" action="{{ route('content.quiz.update', $quiz) }}" class="card card-pad-lg" style="margin-bottom:18px;">
      @csrf @method('PATCH')
      <div class="input-group">
        <label>TITLE</label>
        <input type="text" name="title" required maxlength="160" value="{{ old('title', $quiz->title) }}"/>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="input-group">
          <label>SUBJECT</label>
          <select name="subject_id">
            <option value="">— None —</option>
            @foreach($subjects as $s)
              <option value="{{ $s->id }}" {{ $quiz->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="input-group">
          <label>CHAPTER</label>
          <select name="chapter_id">
            <option value="">— None —</option>
            @foreach($chapters as $c)
              <option value="{{ $c->id }}" {{ $quiz->chapter_id == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
        <div class="input-group">
          <label>DURATION (min)</label>
          <input type="number" name="duration_min" required min="1" max="300" value="{{ $quiz->duration_min }}"/>
        </div>
        <div class="input-group">
          <label>PASS MARKS</label>
          <input type="number" name="pass_marks" min="0" max="{{ $quiz->total_marks }}" value="{{ $quiz->pass_marks }}"/>
        </div>
        <div class="input-group">
          <label>STATUS</label>
          <select name="is_published">
            <option value="0" {{ ! $quiz->is_published ? 'selected' : '' }}>Draft</option>
            <option value="1" {{ $quiz->is_published ? 'selected' : '' }}>Published</option>
          </select>
        </div>
      </div>
      <button class="btn btn-primary" type="submit">Save Quiz Settings</button>
    </form>

    <div class="section-head">
      <h2>Questions ({{ $quiz->questions->count() }})</h2>
    </div>

    @if($quiz->questions->isEmpty())
      <div class="card"><p style="color:var(--text-2);">No questions yet — add one on the right.</p></div>
    @else
      <div class="grid grid-list">
        @foreach($quiz->questions as $q)
          <div class="card" style="padding:18px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
              <div style="flex:1;min-width:0;">
                <div style="font-size:11px;font-weight:700;color:var(--primary-dark);letter-spacing:.5px;">Q{{ $q->sort_order }} · {{ strtoupper($q->type) }} · {{ $q->marks }} marks</div>
                <div style="font-size:15px;font-weight:700;margin-top:4px;">{{ $q->body }}</div>
                @if(! empty($q->options))
                  <div style="margin-top:10px;display:grid;gap:6px;">
                    @foreach($q->options as $opt)
                      @php $key = $opt['key'] ?? '?'; $isCorrect = in_array($key, (array) $q->correct_answer, true); @endphp
                      <div style="display:flex;gap:8px;font-size:13px;padding:6px 10px;border-radius:8px;background: {{ $isCorrect ? 'var(--success-light)' : 'var(--bg-2)' }};color: {{ $isCorrect ? 'var(--success)' : 'var(--text-2)' }};">
                        <b>{{ $key }}.</b> {{ $opt['text'] }}
                        @if($isCorrect) <span style="margin-left:auto;font-weight:800;">✓</span> @endif
                      </div>
                    @endforeach
                  </div>
                @else
                  <div style="font-size:13px;color:var(--text-2);margin-top:8px;">Correct answer: <b>{{ implode(', ', (array) $q->correct_answer) }}</b></div>
                @endif
                @if($q->explanation)
                  <div style="font-size:12px;color:var(--text-2);background:var(--bg-2);padding:8px 12px;border-radius:8px;margin-top:8px;">💡 {{ $q->explanation }}</div>
                @endif
              </div>
              <form method="POST" action="{{ route('content.question.delete', $q) }}" onsubmit="return confirm('Delete this question?');">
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
    <div class="card card-pad-lg" style="position:sticky;top:24px;">
      <div class="section-head" style="margin-bottom:14px;">
        <h2>+ Add Question</h2>
      </div>
      <form method="POST" action="{{ route('content.question.store', $quiz) }}">
        @csrf
        <div class="input-group">
          <label>QUESTION</label>
          <textarea name="body" rows="3" required placeholder="What's your question?"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 100px;gap:10px;">
          <div class="input-group">
            <label>TYPE</label>
            <select name="type" id="q-type">
              <option value="mcq">Multiple Choice</option>
              <option value="tf">True / False</option>
              <option value="short">Short Answer</option>
            </select>
          </div>
          <div class="input-group">
            <label>MARKS</label>
            <input type="number" name="marks" required min="1" max="50" value="2"/>
          </div>
        </div>

        <div id="opts-block">
          <div style="font-size:11px;font-weight:700;color:var(--text-3);letter-spacing:.6px;margin-bottom:6px;">OPTIONS</div>
          @foreach(['A','B','C','D'] as $k)
            <div class="input-group" style="margin-bottom:8px;">
              <input type="text" name="options[]" placeholder="Option {{ $k }}" maxlength="240"/>
            </div>
          @endforeach
        </div>

        <div class="input-group">
          <label>CORRECT ANSWER</label>
          <input type="text" name="correct_answer" required placeholder="e.g. B (or 'true' / a short answer)"/>
        </div>
        <div class="input-group">
          <label>EXPLANATION (optional)</label>
          <textarea name="explanation" rows="2" placeholder="Why is this the answer?"></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">+ Add Question</button>
      </form>
    </div>
  </aside>
</div>

@push('scripts')
<script>
  const t = document.getElementById('q-type');
  const opts = document.getElementById('opts-block');
  t.addEventListener('change', () => {
    opts.style.display = t.value === 'mcq' ? '' : 'none';
  });
</script>
@endpush
@endsection
