<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form | Sistem Kepegawaian</title>
    <link rel="stylesheet" href="{{asset('assets/new.css')}}" type="text/css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="wrapper">

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <h1>Login</h1>
        <div class="input-box">
            <input type="text" name="email" placeholder="Email" required>
            <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if($errors->any())
  <script>
      Swal.fire({
          icon: 'error',
          title: 'Login Gagal',
          text: '{{ $errors->first() }}',
      });
  </script>
  @endif
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
