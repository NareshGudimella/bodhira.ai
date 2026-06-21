@extends($layout ?? 'layouts.teacher')
@section('title', 'Edit · '.$lesson->title)

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('content.library') }}">Content Library</a>
  <span class="sep">/</span>
  <a href="{{ route('content.subject', $lesson->chapter->subject) }}">{{ $lesson->chapter->subject->name }}</a>
  <span class="sep">/</span>
  <a href="{{ route('content.chapter', $lesson->chapter) }}">{{ $lesson->chapter->title }}</a>
  <span class="sep">/</span>
  <span>Edit lesson</span>
</div>

<div class="page-head">
  <div>
    <div class="title">Edit lesson</div>
    <div class="sub">{{ $lesson->title }} · {{ ucfirst($lesson->type) }}</div>
  </div>
</div>

<div class="grid grid-2">
  <div>
    <div class="card card-pad-lg">
      <form method="POST" action="{{ route('content.lesson.update', $lesson) }}" enctype="multipart/form-data" id="lesson-edit-form">
        @csrf @method('PATCH')

        <div class="input-group">
          <label>TITLE</label>
          <input type="text" name="title" required maxlength="160" value="{{ old('title', $lesson->title) }}"/>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="input-group">
            <label>TYPE</label>
            <select name="type" id="lesson-type" required>
              @foreach(['video' => '▶️ Video (+ optional notes)', 'pdf' => '📄 PDF (+ optional notes)', 'text' => '📝 Text / Notes only'] as $v => $lbl)
                <option value="{{ $v }}" @selected(old('type', $lesson->type) === $v)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          <div class="input-group">
            <label>DURATION (sec)</label>
            <input type="number" name="duration_sec" id="edit-duration" min="0" value="{{ old('duration_sec', $lesson->duration_sec) }}"/>
          </div>
        </div>

        {{-- Current media + replace --}}
        <div id="media-block">
          @if($lesson->content_url)
            <div class="input-group">
              <label>CURRENT MEDIA</label>
              @if($lesson->type === 'video')
                <video src="{{ $lesson->content_url }}" controls preload="metadata" style="width:100%;border-radius:10px;background:#000;max-height:240px;"></video>
              @else
                <a href="{{ $lesson->content_url }}" target="_blank" class="btn btn-sm btn-ghost">Open current file ↗</a>
              @endif
            </div>
          @endif
          <div class="input-group">
            <label>REPLACE FILE <span style="color:var(--text-3);font-weight:500;">(leave empty to keep current)</span></label>
            <input type="file" name="content_file" id="edit-content-file" accept=".mp4,.mov,.webm,.mkv,.pdf"/>
            <small style="color:var(--text-3);font-size:11px;">Max 200 MB video / 50 MB PDF. Uploading a video auto-generates a new thumbnail.</small>
          </div>
          <div class="input-group">
            <label>OR CONTENT URL</label>
            <input type="url" name="content_url" value="{{ old('content_url', $lesson->content_url) }}" placeholder="https://…"/>
          </div>
        </div>

        <div class="input-group">
          <label>NOTES <span style="color:var(--text-3);font-weight:500;">(shown alongside video / pdf)</span></label>
          <textarea name="content_body" rows="8" placeholder="Key points, summary…">{{ old('content_body', $lesson->content_body) }}</textarea>
        </div>

        <div class="input-group">
          <label>THUMBNAIL URL <span style="color:var(--text-3);font-weight:500;">(optional)</span></label>
          <input type="url" name="thumbnail" value="{{ old('thumbnail', $lesson->thumbnail) }}" placeholder="https://…"/>
        </div>
        <div class="input-group">
          <label>OR UPLOAD THUMBNAIL</label>
          <input type="file" name="thumbnail_file" accept="image/*"/>
          @if($lesson->thumbnail)<small style="color:var(--text-3);font-size:11px;">Current: <a href="{{ $lesson->thumbnail }}" target="_blank">view ↗</a></small>@endif
        </div>

        {{-- Auto thumbnail captured from a newly uploaded video --}}
        <div id="edit-auto-thumb" style="display:none;margin-bottom:14px;padding:12px;background:var(--bg-2);border:1px solid var(--border-2);border-radius:12px;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
            <div style="font-size:11px;font-weight:800;color:var(--success);letter-spacing:.5px;">✨ AUTO-EXTRACTED THUMBNAIL</div>
            <button type="button" id="edit-thumb-shuffle" class="btn btn-sm btn-ghost" style="font-size:11px;">↻ Try another frame</button>
          </div>
          <canvas id="edit-thumb-canvas" style="width:100%;border-radius:8px;background:#000;display:block;"></canvas>
          <div style="font-size:11px;color:var(--text-3);margin-top:8px;">Grabbed from the video you just selected. Used unless you upload your own thumbnail above.</div>
        </div>
        <input type="hidden" name="thumbnail_data" id="edit-thumb-data"/>

        <div style="display:flex;gap:18px;margin:6px 0 16px;">
          <label class="checkbox-row"><input type="checkbox" name="is_free" value="1" @checked(old('is_free', $lesson->is_free))/> Free preview</label>
          <label class="checkbox-row"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $lesson->is_published))/> Published</label>
        </div>

        <div style="display:flex;gap:10px;">
          <button class="btn btn-primary" type="submit">Save changes</button>
          <a class="btn btn-ghost" href="{{ route('content.chapter', $lesson->chapter) }}">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <aside>
    <div class="card card-pad-lg">
      <div class="section-head" style="margin-bottom:12px;"><h2>Tips</h2></div>
      <ul style="color:var(--text-2);font-size:14px;line-height:1.7;padding-left:18px;">
        <li>To add a video to this topic, set <b>Type → Video</b> and choose a file under <b>Replace file</b>.</li>
        <li>Re-uploading replaces the old video and removes the previous file.</li>
        <li>Notes display next to the video for students.</li>
        <li>Keep <b>Published</b> on so students can see it.</li>
      </ul>
    </div>
  </aside>
</div>

@push('scripts')
<script>
(function () {
  const fileInput   = document.getElementById('edit-content-file');
  const durationFld = document.getElementById('edit-duration');
  const thumbBlock  = document.getElementById('edit-auto-thumb');
  const thumbCanvas = document.getElementById('edit-thumb-canvas');
  const thumbInput  = document.getElementById('edit-thumb-data');
  const shuffleBtn  = document.getElementById('edit-thumb-shuffle');
  if (!fileInput) return;

  let hiddenVideo = null, blobUrl = null;

  fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file || !file.type.startsWith('video/')) { thumbBlock.style.display = 'none'; thumbInput.value = ''; return; }
    if (blobUrl) URL.revokeObjectURL(blobUrl);
    blobUrl = URL.createObjectURL(file);
    if (!hiddenVideo) { hiddenVideo = document.createElement('video'); hiddenVideo.muted = true; hiddenVideo.playsInline = true; hiddenVideo.preload = 'metadata'; }
    hiddenVideo.src = blobUrl;
    hiddenVideo.addEventListener('loadedmetadata', onMetadata, { once: true });
  });

  function onMetadata() {
    if (durationFld && !durationFld.value) durationFld.value = Math.round(hiddenVideo.duration);
    extractFrameAt(hiddenVideo.duration * 0.25);
  }
  function extractFrameAt(t) {
    hiddenVideo.currentTime = Math.min(t, Math.max(0.1, hiddenVideo.duration - 0.1));
    hiddenVideo.addEventListener('seeked', onSeeked, { once: true });
  }
  function onSeeked() {
    const w = hiddenVideo.videoWidth || 640, h = hiddenVideo.videoHeight || 360;
    thumbCanvas.width = w; thumbCanvas.height = h;
    thumbCanvas.getContext('2d').drawImage(hiddenVideo, 0, 0, w, h);
    try { thumbInput.value = thumbCanvas.toDataURL('image/jpeg', 0.85); thumbBlock.style.display = 'block'; }
    catch (err) { console.warn('thumbnail extraction failed', err); thumbBlock.style.display = 'none'; thumbInput.value = ''; }
  }
  if (shuffleBtn) shuffleBtn.addEventListener('click', () => {
    if (!hiddenVideo || !hiddenVideo.duration) return;
    extractFrameAt((Math.random() * 0.8 + 0.1) * hiddenVideo.duration);
  });
})();
</script>
@endpush
@endsection
