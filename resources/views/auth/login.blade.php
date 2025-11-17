<html>
<head><meta charset="utf-8"><title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header text-center bg-primary text-white"><h3>Login</h3></div>
    <div class="card-body">
      @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif
      <form action="/login" method="POST">@csrf
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control"></div>
        <div class="mb-3"><button class="btn btn-primary w-100" type="submit">Login</button></div>
        <div class="text-center"><a href="/register">Create an account</a></div>
      </form>
    </div>
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body></html>
