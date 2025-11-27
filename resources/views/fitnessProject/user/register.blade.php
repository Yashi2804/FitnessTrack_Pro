<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FitnessTrack_Pro - Register</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>

<div class="wrapper">

  <!-- Left Section -->
  <div class="left-panel">
    <div class="logo-box">
      <h1>FitnessTrack<br><span>_Pro</span></h1>
    </div>
  </div>

  <!-- Right Section -->
  <div class="right-panel">
    <h2 class="title">REGISTER</h2>
    <p class="subtitle">...Commit to be fit...</p>

    <form id="registrationForm" action="{{ route('register.submit') }}" method="POST">
      @csrf

      <div class="input-group">
        <label>Name</label>
        <input type="text" id="name" name="name" required />
      </div>

      <div class="input-group">
        <label>Email</label>
        <input type="email" id="email" name="email" required />
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" id="password" name="password" required />
      </div>

      <div class="input-group">
        <label>Phone</label>
        <input type="text" id="phone" name="phone" />
      </div>

      <div class="input-group">
        <label>Gender</label>
        <input type="text" id="gender" name="gender" />
      </div>

      <div class="input-group">
        <label>Age</label>
        <input type="text" id="age" name="age" />
      </div>

      <div class="input-group">
        <label>Height</label>
        <input type="text" id="height" name="height" />
      </div>

      <div class="input-group">
        <label>Weight</label>
        <input type="text" id="weight" name="weight" />
      </div>

      <button type="submit" class="btn">REGISTER NOW</button>
    </form>

  </div>

</div>

<script src="{{ asset('js/register.js') }}"></script>
</body>
</html>
