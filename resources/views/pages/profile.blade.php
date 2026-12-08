<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | TaskFlow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
body{min-height:100vh;background:#202124;color:white;display:flex;justify-content:center;align-items:center;padding:80px 16px 30px}
.container{width:min(650px,100%);background:#2d2f34;padding:35px 40px;border-radius:20px;box-shadow:0 15px 40px #0003}
.back{position:fixed;top:25px;left:28px;width:44px;height:44px;display:grid;place-items:center;background:#2d2f34;color:white;border:1px solid #4b4e54;border-radius:12px;text-decoration:none;transition:.2s}
.back:hover{background:#3b82f6;transform:translateX(-3px)}
.profile-top{text-align:center;margin-bottom:28px}
.avatar{width:120px;height:120px;margin:0 auto 14px;border-radius:50%;background:#3b82f6;display:grid;place-items:center;overflow:hidden;font-size:38px;font-weight:700;border:4px solid #ffffff20}
.avatar img{width:100%;height:100%;object-fit:cover}
.avatar img[hidden]{display:none}
.photo-actions{display:flex;justify-content:center;gap:9px;flex-wrap:wrap}
.photo-btn{width:auto;padding:8px 15px;background:#3d4046;border:1px solid #555b65;border-radius:8px;color:white;font-size:12px}
.photo-btn:hover{background:#4a4e56}
h1{font-size:26px;margin-top:20px}
.subtitle{font-size:12px;color:#aab1bd;margin-top:5px}
label{display:block;margin:16px 0 7px;font-size:13px;font-weight:600}
input{width:100%;padding:13px 14px;margin-bottom:3px;background:#3d4046;border:1px solid #4a4e56;border-radius:10px;color:white;font-size:13px}
input:focus{outline:2px solid #3b82f6;border-color:transparent}
input::placeholder{color:#9299a5}
.save{width:100%;padding:14px;margin-top:22px;background:#3b82f6;border:0;border-radius:10px;color:white;font-size:15px;font-weight:600;cursor:pointer;transition:.2s}
.save:hover{background:#2563eb}
.message{display:none;padding:11px 13px;margin-top:16px;background:#214b36;border:1px solid #32865a;color:#b9f3ce;border-radius:9px;font-size:12px;text-align:center}
.message.show{display:block}
@media(max-width:520px){.container{padding:25px 20px}.back{top:15px;left:15px}h1{font-size:23px}}
.avatar.has-photo #profileInitials {
    display: none;
}
</style>
</head>

<body>

<a href="{{ route('dashboard') }}" class="back" title="Back to Dashboard" aria-label="Back to Dashboard">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>
</svg>
</a>

<main class="container">

<div class="profile-top">
  <div class="avatar" id="profileAvatar">
    <span id="profileInitials">?</span>
    <img id="profileImage" alt="Profile picture" hidden>
  </div>

  <div class="photo-actions">
    <button type="button" class="photo-btn" id="changePhoto">📷 Change Photo</button>
    <button type="button" class="photo-btn" id="removePhoto">Remove Photo</button>
  </div>

  <input type="file" id="photoInput" accept="image/*" hidden>

  <h1>My Profile</h1>
  <p class="subtitle">Manage your personal information</p>
</div>

<form id="profileForm">

  <label for="name">Full Name</label>
  <input id="name" type="text" placeholder="Enter your full name" autocomplete="name" required>

  <label for="email">Email</label>
  <input id="email" type="email" placeholder="Enter your email" autocomplete="email" required>

  <label for="course">Course</label>
  <input id="course" type="text" placeholder="Enter your course" required>

  <label for="section">Section</label>
  <input id="section" type="text" placeholder="Enter your section" required>

  <button type="submit" class="save" id="saveProfileButton">Save Changes</button>

</form>

<div class="message" id="saveMessage" role="status">
  ✓ Profile successfully saved!
</div>

</main>

<script src="{{ asset('js/profile.js') }}" defer></script>
</body>
</html>
