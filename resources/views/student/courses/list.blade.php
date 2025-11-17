<html>

<head>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
  <div class="container">
    <h2>Available Courses</h2>
    <table class="table" border="1" cellpadding="10">
      <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Duration</th>
        <th>Teacher</th>
        <th>Action</th>
      </tr>
      @foreach($courses as $c)
        <tr>
          <td>{{ $c->title }}</td>
          <td>{{ $c->description }}</td>
          <td>{{ $c->duration }}</td>
          <td>{{ $c->teacher->name }}</td>
          <td><a href="/enroll/{{ $c->id }}" class="btn btn-primary">Enroll</a></td>
        </tr>
      @endforeach
    </table>
    <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>