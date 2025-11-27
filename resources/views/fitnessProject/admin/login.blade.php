<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin_Login - FitnessTrack Pro</title>
  <link rel="stylesheet" href="{{ asset('css/userlogin.css') }}">
</head>

<body>

<div class="wrapper">

  <!-- Left Gradient Panel -->
  <div class="left-panel"></div>

  <!-- Right Login Panel -->
  <div class="right-panel">

    <h2 class="title"> ADMIN LOGIN</h2>
    <p class="subtitle">Welcome back</p>

    <form id="loginForm"  action="{{ route('admin.login.submit') }}" method="POST">
      @csrf

      <div class="input-group">
        <label for="loginEmail">Email</label>
        <input type="email" id="loginEmail" name="email" required />
      </div>

      <div class="input-group">
        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" name="password" required />
      </div>

      <button type="submit" class="btn">LOGIN</button>
    </form>

  </div>

</div>

<script src="{{ asset('js/register.js') }}"></script>
</body>
</html>
