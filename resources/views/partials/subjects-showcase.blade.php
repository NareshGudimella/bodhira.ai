{{-- Self-contained "subjects available" showcase (student holding the board).
     Works in any layout — ships its own FontAwesome + scoped CSS, no theme deps. --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    .subj-showcase { --m:#5C1A26; --md:#2A0E13; --g:#C49560; --g2:#A87840; --gb:#E2B873; margin:36px 0; }
    .subj-showcase * { box-sizing:border-box; }
    .subj-showcase .ss-container { max-width:1180px; margin:0 auto; }
    .subj-showcase .subj-stage { position:relative; }
    .subj-showcase .subj-girl {
        position:absolute; left:0; bottom:0; z-index:3; width:auto; height:100%;
        max-height:560px; pointer-events:none; filter:drop-shadow(2px 16px 26px rgba(42,14,19,.22));
    }
    .subj-showcase .subj-board {
        position:relative; z-index:2; margin-left:150px;
        background:#FBF6EF; border:1px solid #ECE0CF; border-radius:24px;
        padding:44px 44px 38px 108px; box-shadow:0 30px 70px -34px rgba(42,14,19,.30);
    }
    .subj-showcase .section-heading { text-align:left; margin-bottom:26px; }
    .subj-showcase .sub-heading {
        display:inline-flex; align-items:center; gap:9px; margin:0 0 10px; font-weight:700;
        text-transform:uppercase; letter-spacing:.08em; font-size:13px; color:var(--g2);
    }
    .subj-showcase .heading-icon {
        width:26px; height:26px; border-radius:8px; display:inline-grid; place-items:center;
        background:linear-gradient(135deg,var(--g),#45121c); color:#fff; font-size:11px;
    }
    .subj-showcase .heading-icon i { color:#fff; }
    .subj-showcase .section-title {
        font-family:'Poppins',sans-serif; font-size:30px; line-height:1.18; font-weight:800;
        letter-spacing:-.02em; color:var(--md); margin:0;
    }
    .subj-showcase .subj-grid {
        display:grid; grid-template-columns:repeat(2,1fr); gap:16px;
    }
    .subj-showcase .subj-card {
        display:flex; align-items:center; gap:15px; position:relative; overflow:hidden;
        background:#fff; border:1px solid #EFE6DA; border-radius:14px; padding:16px 18px;
        box-shadow:0 1px 2px rgba(16,24,40,.05); transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .subj-showcase .subj-card::before {
        content:""; position:absolute; left:0; top:0; bottom:0; width:4px;
        background:linear-gradient(180deg,var(--g),#45121c); transform:scaleY(0); transform-origin:top; transition:transform .25s ease;
    }
    .subj-showcase .subj-card:hover { transform:translateY(-4px); border-color:#E2C79C; box-shadow:0 22px 42px -26px rgba(42,14,19,.45); }
    .subj-showcase .subj-card:hover::before { transform:scaleY(1); }
    .subj-showcase .subj-ic {
        flex:none; width:48px; height:48px; border-radius:12px; display:grid; place-items:center;
        color:#fff; font-size:18px; background:linear-gradient(135deg,var(--g),#45121c);
        box-shadow:0 8px 16px -10px rgba(69,18,28,.55); transition:transform .25s ease;
    }
    .subj-showcase .subj-ic i { color:#fff !important; }
    .subj-showcase .subj-card:hover .subj-ic { transform:scale(1.06) rotate(-3deg); }
    .subj-showcase .subj-meta { display:flex; flex-direction:column; line-height:1.3; }
    .subj-showcase .subj-name { font-family:'Poppins',sans-serif; font-weight:700; color:var(--md); font-size:15.5px; }
    .subj-showcase .subj-sub { font-size:12px; color:#9b8674; margin-top:2px; }
    .subj-showcase .subj-classes {
        display:flex; flex-wrap:wrap; gap:12px; align-items:center;
        margin:24px 0 0; padding-top:24px; border-top:1px solid #E7DAC7;
    }
    .subj-showcase .subj-classes-label { font-size:12px; font-weight:800; color:#9b8674; text-transform:uppercase; letter-spacing:.09em; margin-right:4px; }
    .subj-showcase .subj-chip {
        display:inline-flex; align-items:center; gap:9px; background:#fff; border:1px solid #E9DDCC;
        border-radius:999px; padding:9px 16px; font-weight:600; color:var(--m); font-size:13.5px;
        transition:background .2s ease, border-color .2s ease, transform .2s ease;
    }
    .subj-showcase .subj-chip i { color:var(--g2); font-size:13px; }
    .subj-showcase .subj-chip:hover { background:#FDF4E8; border-color:var(--g); transform:translateY(-2px); }
    @media (max-width:1199px){
        .subj-showcase .subj-girl { max-height:500px; }
        .subj-showcase .subj-board { margin-left:130px; padding-left:80px; }
    }
    @media (max-width:880px){
        .subj-showcase .subj-girl { max-height:430px; }
        .subj-showcase .subj-board { margin-left:118px; padding:30px 24px 28px 64px; }
    }
    /* On phones hide the student photo and let the board go full-width. */
    @media (max-width:600px){
        .subj-showcase { overflow-x:hidden; }
        .subj-showcase .subj-girl { display:none; }
        .subj-showcase .subj-board { position:relative; margin-left:0; min-width:0; padding:26px 18px 24px; }
        .subj-showcase .subj-grid { grid-template-columns:minmax(0,1fr) !important; gap:11px; }
        .subj-showcase .subj-card { padding:13px 14px; gap:11px; min-width:0; }
        .subj-showcase .subj-meta { min-width:0; flex:1 1 0%; }
        .subj-showcase .subj-name, .subj-showcase .subj-sub { white-space:normal; overflow-wrap:anywhere; }
        .subj-showcase .section-title { font-size:21px; line-height:1.22; overflow-wrap:anywhere; }
        .subj-showcase .subj-ic { width:42px; height:42px; font-size:16px; }
        .subj-showcase .subj-classes { gap:8px; }
        .subj-showcase .subj-chip { padding:8px 13px; font-size:12.5px; }
    }
</style>

@php
    $ssSubjects = [
        ['fa-calculator', 'Mathematics', 'Concepts, practice & tests'],
        ['fa-flask', 'Science', 'Physics • Chemistry • Biology'],
        ['fa-book-open', 'English', 'Reading, grammar & writing'],
        ['fa-pen-fancy', 'Hindi', 'व्याकरण एवं साहित्य'],
        ['fa-earth-asia', 'Social Studies', 'History, Civics & Geography'],
        ['fa-laptop-code', 'Computer Science', 'Coding & digital skills'],
        ['fa-seedling', 'EVS / GK', 'Environment & awareness'],
        ['fa-language', 'Sanskrit', 'Language & grammar'],
        ['fa-brain', 'Mental Maths', 'Speed & reasoning'],
    ];
    $ssClasses = [
        ['fa-shapes', 'Class 1 – 5 (Primary)'],
        ['fa-book', 'Class 6 – 8 (Middle)'],
        ['fa-graduation-cap', 'Class 9 – 10 (Secondary)'],
        ['fa-user-graduate', 'Class 11 – 12 (Sr. Secondary)'],
    ];
@endphp
<section class="subj-showcase">
    <div class="ss-container">
        <div class="subj-stage">
            <img class="subj-girl" src="{{ asset_v('assets/img/images/subjects-student.webp') }}"
                alt="A school student showing the subjects available on Bodhira.ai">
            <div class="subj-board">
                <div class="section-heading">
                    <h4 class="sub-heading"><span class="heading-icon"><i class="fa-solid fa-bolt"></i></span>Subjects Available</h4>
                    <h2 class="section-title">Every Major Subject. Every Class. One Platform.</h2>
                </div>
                <div class="subj-grid">
                    @foreach($ssSubjects as $s)
                        <div class="subj-card">
                            <span class="subj-ic"><i class="fa-solid {{ $s[0] }}"></i></span>
                            <span class="subj-meta">
                                <span class="subj-name">{{ $s[1] }}</span>
                                <span class="subj-sub">{{ $s[2] }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>
                <div class="subj-classes">
                    <span class="subj-classes-label">Browse by class</span>
                    @foreach($ssClasses as $c)
                        <span class="subj-chip"><i class="fa-solid {{ $c[0] }}"></i>{{ $c[1] }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
