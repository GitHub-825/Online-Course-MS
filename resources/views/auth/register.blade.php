<html>
<head><meta charset="utf-8"><title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header text-center bg-primary text-white"><h3>Register</h3></div>
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form action="/register" method="POST">
        @csrf
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control"></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control"></div>
        <div class="mb-3"><label>Role</label>
          <select name="role" class="form-control">
            <option value="teacher">teacher</option>
            <option value="student">student</option>
          </select>
        </div>
        <div class="mb-3"><button class="btn btn-primary w-100" type="submit">Register</button></div>
        <div class="text-center"><a href="/login">Already have an account? Login</a></div>
      </form>
    </div>
  </div>
</div>
<script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body></html>
