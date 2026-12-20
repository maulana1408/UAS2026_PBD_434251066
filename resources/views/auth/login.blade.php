<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Praktikum PBD</title>
<style>
 :root{color-scheme:dark;--border:rgba(255,255,255,.09);--text:#e8e6e1;--muted:#8b8f9a;--accent:#d4af6a}
 *{box-sizing:border-box}
 body{margin:0;min-height:100vh;display:grid;place-items:center;padding:16px;font-family:'Segoe UI',system-ui,sans-serif;color:var(--text);
  background:radial-gradient(circle at 8% 8%,rgba(212,175,106,.12) 0,transparent 38%),
             radial-gradient(circle at 92% 92%,rgba(99,102,241,.10) 0,transparent 42%),#0b0d12}
 .box{width:min(400px,100%);padding:32px 30px;border-radius:20px;background:rgba(255,255,255,.04);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid var(--border);box-shadow:0 20px 60px rgba(0,0,0,.55)}
 h1{margin:0;font-size:1.15rem;letter-spacing:1px;text-transform:uppercase;color:var(--accent);font-weight:600}
 p.sub{margin:4px 0 22px;color:var(--muted);font-size:.85rem}
 label{display:block;margin:14px 0 5px;font-size:.82rem;color:var(--muted)}
 input{width:100%;padding:11px 12px;border-radius:10px;border:1px solid var(--border);background:rgba(255,255,255,.04);color:var(--text);font-size:.95rem;outline:none;transition:.2s}
 input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(212,175,106,.15)}
 button{width:100%;margin-top:22px;padding:11px;border:0;border-radius:10px;cursor:pointer;font-size:.95rem;font-weight:600;color:#1a1407;
  background:linear-gradient(135deg,#e2c284,#c19a4e);box-shadow:0 4px 16px rgba(212,175,106,.22);transition:.2s}
 button:hover{transform:translateY(-1px);filter:brightness(1.08)}
 .err{margin-top:14px;padding:10px 14px;border-radius:10px;background:rgba(248,113,113,.10);border:1px solid rgba(248,113,113,.30);color:#fca5a5;font-size:.88rem}

 .pw-wrap{position:relative}
 .pw-wrap input{padding-right:44px}
 .pw-wrap .eye{position:absolute;top:50%;right:6px;transform:translateY(-50%);width:34px;height:34px;margin:0;padding:0;
  display:grid;place-items:center;background:none;box-shadow:none;border-radius:8px;color:var(--muted)}
 .pw-wrap .eye:hover{transform:translateY(-50%);filter:none;color:var(--accent)}
 .pw-wrap .eye svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
 .pw-wrap .eye .off{display:none}
 .pw-wrap .eye.show .on{display:none}
 .pw-wrap .eye.show .off{display:block}
</style></head><body>
<form class="box" method="POST" action="{{ url('/login') }}">
 @csrf
 <h1>Praktikum PBD</h1>
 <p class="sub">Masuk untuk melanjutkan</p>
 <label for="username">Username</label>
 <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
 <label for="password">Password</label>
 <div class="pw-wrap">
  <input id="password" type="password" name="password" autocomplete="current-password" required>
  <button type="button" class="eye" id="togglePw" aria-label="Tampilkan password" title="Tampilkan password">
   <svg class="on" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
   <svg class="off" viewBox="0 0 24 24"><path d="M17.94 17.94A10.9 10.9 0 0 1 12 19c-7 0-11-7-11-7a19.8 19.8 0 0 1 5.06-5.94M9.9 4.24A10.9 10.9 0 0 1 12 5c7 0 11 7 11 7a19.9 19.9 0 0 1-3.17 4.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
  </button>
 </div>
 @if ($errors->any())
  <div class="err">{{ $errors->first() }}</div>
 @endif
 <button type="submit">Masuk</button>
</form>

<script>
 (function () {
  var input = document.getElementById('password');
  var btn = document.getElementById('togglePw');
  btn.addEventListener('click', function () {
   var tampil = input.type === 'password';
   input.type = tampil ? 'text' : 'password';
   btn.classList.toggle('show', tampil);
   btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
   btn.title = tampil ? 'Sembunyikan password' : 'Tampilkan password';
   input.focus();
  });
 })();
</script>
</body></html>
