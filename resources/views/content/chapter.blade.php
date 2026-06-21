@extends($layout ?? 'layouts.teacher')
@section('title', $chapter->title)

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('content.library') }}">Content Library</a>
  <span class="sep">/</span>
  <a href="{{ route('content.subject', $chapter->subject) }}">{{ $chapter->subject->name }}</a>
  <span class="sep">/</span>
  <span>{{ $chapter->title }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">{{ $chapter->title }}</div>
    <div class="sub">{{ $chapter->lessons->count() }} lesson{{ $chapter->lessons->count() === 1 ? '' : 's' }} · {{ $chapter->is_published ? 'Published' : 'Draft' }}</div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <div class="section-head">
      <h2>Lessons</h2>
    </div>

    @if($chapter->lessons->isEmpty())
      <div class="card"><p style="color:var(--text-2);">No lessons yet — upload one on the right.</p></div>
    @else
      <div class="grid grid-list">
        @foreach($chapter->lessons->sortBy('sort_order') as $l)
          <div class="lesson-row">
            <div class="type-icon">{{ $l->type === 'pdf' ? '📄' : ($l->type === 'text' ? '📝' : '▶️') }}</div>
            <div class="body">
              <div class="title">{{ $l->sort_order }}. {{ $l->title }}</div>
              <div class="sub">
                {{ ucfirst($l->type) }}
                @if($l->duration_sec) · {{ intdiv($l->duration_sec, 60) }} min @endif
                @if($l->content_body) · 📝 notes @endif
                @if($l->thumbnail) · 🖼️ thumb @endif
                @if($l->is_free) · <span style="color:var(--success);font-weight:700;">Free</span> @endif
                · {{ $l->is_published ? 'Published' : 'Draft' }}
              </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <a class="btn btn-sm btn-ghost" href="{{ route('content.lesson.edit', $l) }}" title="Edit lesson / replace video">✎ Edit</a>
              <form method="POST" action="{{ route('content.lesson.delete', $l) }}" onsubmit="return confirm('Delete this lesson?');">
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
        <h2>+ New Lesson</h2>
      </div>
      <form method="POST" action="{{ route('content.lesson.store', $chapter) }}" enctype="multipart/form-data" id="lesson-form">
        @csrf
        <div class="input-group">
          <label>TITLE</label>
          <input type="text" name="title" required maxlength="160" placeholder="Lesson title"/>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="input-group">
            <label>TYPE</label>
            <select name="type" id="lesson-type" required>
              <option value="video">▶️ Video (+ optional notes)</option>
              <option value="pdf">📄 PDF (+ optional notes)</option>
              <option value="text">📝 Text / Notes only</option>
            </select>
          </div>
          <div class="input-group">
            <label>DURATION (sec)</label>
            <input type="number" name="duration_sec" min="0" id="duration-field" placeholder="auto"/>
          </div>
        </div>

        {{-- Media (video or pdf) — hidden for text lessons --}}
        <div id="media-block">
          <div class="input-group">
            <label>CONTENT URL <span style="color:var(--text-3);font-weight:500;">(or upload below)</span></label>
            <input type="url" name="content_url" placeholder="https://…"/>
          </div>
          <div class="input-group">
            <label>UPLOAD FILE</label>
            <input type="file" name="content_file" id="content-file" accept=".mp4,.mov,.webm,.mkv,.pdf"/>
            <small style="color:var(--text-3);font-size:11px;">Max 200 MB video / 50 MB PDF</small>
          </div>
        </div>

        {{-- Notes — ALWAYS visible. For video/pdf lessons these show alongside the player. --}}
        <div class="input-group">
          <label>NOTES <span style="color:var(--text-3);font-weight:500;">(markdown, shown alongside video / pdf)</span></label>
          <textarea name="content_body" rows="5" placeholder="Key points, formulas, summary…"></textarea>
        </div>

        {{-- Thumbnail: explicit URL, explicit upload, OR auto-extract from video --}}
        <div class="input-group">
          <label>THUMBNAIL URL <span style="color:var(--text-3);font-weight:500;">(optional)</span></label>
          <input type="url" name="thumbnail" placeholder="https://…"/>
        </div>
        <div class="input-group">
          <label>OR UPLOAD THUMBNAIL</label>
          <input type="file" name="thumbnail_file" accept="image/*"/>
        </div>

        {{-- Auto thumbnail preview --}}
        <div id="auto-thumb-block" style="display:none;margin-bottom:14px;padding:12px;background:var(--bg-2);border:1px solid var(--border-2);border-radius:12px;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
            <div style="font-size:11px;font-weight:800;color:var(--success);letter-spacing:.5px;">✨ AUTO-EXTRACTED THUMBNAIL</div>
            <button type="button" id="thumb-shuffle" class="btn btn-sm btn-ghost" style="font-size:11px;">↻ Try another frame</button>
          </div>
          <canvas id="thumb-canvas" style="width:100%;border-radius:8px;background:#000;display:block;"></canvas>
          <div style="font-size:11px;color:var(--text-3);margin-top:8px;">Grabbed from your uploaded video. Will be used unless you upload your own thumbnail above.</div>
        </div>

        {{-- Hidden field carries the auto-extracted thumbnail as a data URL --}}
        <input type="hidden" name="thumbnail_data" id="thumbnail-data"/>

        <div style="display:flex;gap:12px;margin-bottom:14px;">
          <label class="checkbox-row"><input type="checkbox" name="is_free" value="1"/> Free preview</label>
          <label class="checkbox-row"><input type="checkbox" name="is_published" value="1" checked/> Published</label>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Add Lesson</button>
      </form>
    </div>
  </aside>
</div>

@push('scripts')
<script>
(function () {
  const typeSel    = document.getElementById('lesson-type');
  const mediaBlock = document.getElementById('media-block');
  const fileInput  = document.getElementById('content-file');
  const durationFld= document.getElementById('duration-field');
  const thumbBlock = document.getElementById('auto-thumb-block');
  const thumbCanvas= document.getElementById('thumb-canvas');
  const thumbInput = document.getElementById('thumbnail-data');
  const shuffleBtn = document.getElementById('thumb-shuffle');

  let hiddenVideo = null;
  let blobUrl     = null;

  function toggleType() {
    const isText = typeSel.value === 'text';
    mediaBlock.style.display = isText ? 'none' : '';
  }
  typeSel.addEventListener('change', toggleType);
  toggleType();

  fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;

    // Only auto-extract for video files
    if (!file.type.startsWith('video/')) {
      thumbBlock.style.display = 'none';
      thumbInput.value = '';
      return;
    }

    if (blobUrl) URL.revokeObjectURL(blobUrl);
    blobUrl = URL.createObjectURL(file);

    if (!hiddenVideo) {
      hiddenVideo = document.createElement('video');
      hiddenVideo.muted = true;
      hiddenVideo.playsInline = true;
      hiddenVideo.preload = 'metadata';
    }

    hiddenVideo.src = blobUrl;
    hiddenVideo.addEventListener('loadedmetadata', onMetadata, { once: true });
  });

  function onMetadata() {
    if (durationFld && !durationFld.value) {
      durationFld.value = Math.round(hiddenVideo.duration);
    }
    extractFrameAt(hiddenVideo.duration * 0.25);
  }

  function extractFrameAt(t) {
    hiddenVideo.currentTime = Math.min(t, Math.max(0.1, hiddenVideo.duration - 0.1));
    hiddenVideo.addEventListener('seeked', onSeeked, { once: true });
  }

  function onSeeked() {
    const w = hiddenVideo.videoWidth || 640;
    const h = hiddenVideo.videoHeight || 360;
    thumbCanvas.width = w;
    thumbCanvas.height = h;
    const ctx = thumbCanvas.getContext('2d');
    ctx.drawImage(hiddenVideo, 0, 0, w, h);
    try {
      const dataUrl = thumbCanvas.toDataURL('image/jpeg', 0.85);
      thumbInput.value = dataUrl;
      thumbBlock.style.display = 'block';
    } catch (err) {
      // Some browsers throw if the canvas is "tainted" (cross-origin). Local file
      // uploads should not hit this — but if they do, just leave the upload field
      // available as fallback.
      console.warn('thumbnail extraction failed', err);
      thumbBlock.style.display = 'none';
      thumbInput.value = '';
    }
  }

  shuffleBtn.addEventListener('click', () => {
    if (!hiddenVideo || !hiddenVideo.duration) return;
    // Pick a random timestamp in the middle 80% of the video
    const t = (Math.random() * 0.8 + 0.1) * hiddenVideo.duration;
    extractFrameAt(t);
  });
})();
</script>
@endpush
@endsection
