/* Injects the correct role sidebar into every framed screen.
   Usage: <aside class="sidebar" data-side="student" data-active="dash"></aside> */
(function () {
  const link = (key, active, ico, label) =>
    `<div class="nav-link ${key === active ? 'active' : ''}"><span class="ico">${ico}</span> ${label}</div>`;

  const userCard = (initial, grad, name, role, lvl) => `
    <div class="sidebar-user">
      <div class="top">
        <div class="avatar" style="${grad}">${initial}</div>
        <div><div class="name">${name}</div><div class="role">${role}</div></div>
      </div>
      ${lvl ? `<div class="lvlbar"><div class="xpline"><span>⭐ 280 XP</span><span>280 / 350</span></div><div class="track"><div class="fill" style="width:80%"></div></div></div>` : ''}
      <button class="logout-btn">⎋ Logout</button>
    </div>`;

  const brand = (mark, sub) =>
    `<div class="sidebar-brand">` +
      `<img class="brand-img" src="../assets/img/logo/bodhira-logo.png" alt="Bodhira" onerror="this.closest('.sidebar-brand').classList.add('noimg')">` +
      `<div class="brand-mark">${mark}</div>` +
      `<div class="brand-txt"><div class="title">Bodhira</div><div class="sub">${sub}</div></div>` +
    `</div>`;

  const sides = {
    student: (a) => brand('🧠', 'LMS') +
      `<div class="nav-group"><div class="label">LEARN</div>` +
      link('dash', a, '🏠', 'Dashboard') + link('subjects', a, '📚', 'Subjects') +
      link('quiz', a, '✏️', 'Quizzes') + link('assign', a, '📄', 'Assignments') +
      link('ai', a, '🤖', 'AI Doubt Solver') + link('live', a, '📹', 'Live Classes') + `</div>` +
      `<div class="nav-group"><div class="label">ACCOUNT</div>` +
      link('profile', a, '👤', 'Profile') + link('settings', a, '⚙️', 'Settings') + `</div>` +
      userCard('R', 'background:linear-gradient(135deg,#C42060,#7A1F3D);color:#fff', 'Rahul Verma', 'Student · Level 4', true),

    teacher: (a) => brand('📚', 'TEACHER') +
      `<div class="nav-group"><div class="label">TEACH</div>` +
      link('dash', a, '🏠', 'Dashboard') + link('classes', a, '👥', 'My Classes') +
      link('assign', a, '📄', 'Assignments') + link('quiz', a, '✏️', 'Quizzes') +
      link('live', a, '📹', 'Live Classes') + link('chat', a, '💬', 'Parent Chats') + `</div>` +
      userCard('A', 'background:linear-gradient(135deg,#C42060,#7A1F3D);color:#fff', 'Anita Sharma', 'Teacher', false),

    parent: (a) => brand('📖', 'PARENT') +
      `<div class="nav-group"><div class="label">OVERVIEW</div>` +
      link('dash', a, '🏠', 'Dashboard') + link('chat', a, '💬', 'My Chats') + `</div>` +
      `<div class="nav-group"><div class="label">MY CHILD</div>` +
      `<div class="nav-link"><span class="ico">🧒</span> Rahul Verma ›</div></div>` +
      userCard('S', 'background:linear-gradient(135deg,#C42060,#7A1F3D);color:#fff', 'Suresh Verma', 'Parent', false),

    admin: (a) => brand('🏫', 'ADMIN') +
      `<div class="nav-group"><div class="label">OVERVIEW</div>` +
      link('dash', a, '🏠', 'Dashboard') + link('analytics', a, '📊', 'Analytics') + `</div>` +
      `<div class="nav-group"><div class="label">MANAGE</div>` +
      link('users', a, '👥', 'Users') + link('classes', a, '🏫', 'Classes') +
      link('subjects', a, '📚', 'Subjects') + link('syllabus', a, '📗', 'Syllabus') +
      link('billing', a, '💳', 'Billing') + `</div>` +
      userCard('D', 'background:linear-gradient(135deg,#C49560,#A87840)', 'Demo Admin', 'Administrator', false),
  };

  document.querySelectorAll('.sidebar[data-side]').forEach((el) => {
    const fn = sides[el.dataset.side];
    if (fn) el.innerHTML = fn(el.dataset.active || '');
  });
})();
