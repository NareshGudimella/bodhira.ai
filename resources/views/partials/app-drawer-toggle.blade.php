{{-- Mobile drawer controls for the app-shell sidebar (student/teacher/parent).
     Hidden on desktop via CSS; shown < 900px. --}}
<button class="nav-burger" type="button" onclick="document.body.classList.toggle('nav-open')" aria-label="Open menu">☰</button>
<div class="app-backdrop" onclick="document.body.classList.remove('nav-open')"></div>
