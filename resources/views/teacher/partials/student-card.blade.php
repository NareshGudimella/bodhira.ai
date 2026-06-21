@php
  /** @var \App\Models\User $s */
  /** @var \App\Models\Klass $class */
  $stuGrads = [['#7C3AED','#4C1D95'],['#1D4ED8','#0C2D6B'],['#0F766E','#053B36'],['#B45309','#6B3410'],['#BE185D','#701A3A'],['#15803D','#0A3D1E']];
  [$g1,$g2] = $stuGrads[($i ?? 0) % count($stuGrads)];
  $roll = $s->pivot->roll_no ?? '';
  $st   = $s->status ?? 'active';
@endphp
<div class="stu-card {{ $st !== 'active' ? 'is-'.$st : '' }}"
     data-name="{{ strtolower($s->name) }}" data-roll="{{ strtolower($roll) }}"
     data-sname="{{ $s->name }}" data-rollno="{{ $roll }}"
     data-email="{{ $s->email }}" data-phone="{{ $s->phone }}"
     data-dob="{{ optional($s->dob)->format('Y-m-d') }}" data-gender="{{ $s->gender }}"
     data-status="{{ $st }}"
     data-update="{{ route('teacher.class.student.update', [$class, $s]) }}"
     data-statusurl="{{ route('teacher.class.student.status', [$class, $s]) }}"
     data-delete="{{ route('teacher.class.student.destroy', [$class, $s]) }}">
  <div class="stu-head">
    @if($s->avatar)
      <img class="av-img av-52" src="{{ $s->avatar }}" alt="{{ $s->name }}">
    @else
      <div class="av-init av-52" style="background:linear-gradient(135deg,{{ $g1 }},{{ $g2 }});">{{ strtoupper(mb_substr($s->name,0,1)) }}</div>
    @endif
    <div class="info">
      <div class="stu-name">{{ $s->name }}</div>
      <div class="stu-roll">Roll {{ $roll !== '' ? $roll : '—' }} · 🎓 Student</div>
    </div>
    @if($st === 'blocked')
      <span class="stu-state st-block">Blocked</span>
    @elseif($st === 'on_hold')
      <span class="stu-state st-hold">On hold</span>
    @endif
  </div>
  <div class="stu-actions">
    <a class="btn btn-primary btn-sm" href="{{ route('teacher.student', $s->id) }}">View profile</a>
    <a class="btn btn-outline btn-sm sq" href="{{ route('chat.with.parent', $s->id) }}" title="Chat parent">💬</a>
    <button type="button" class="btn btn-ghost btn-sm sq stu-manage" title="Manage" onclick="stuManage(this)">⚙</button>
  </div>
</div>
