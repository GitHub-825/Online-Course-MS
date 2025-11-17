<!doctype html>
<html>

<head>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-light">
  <div class="container mt-3">
    <div class="d-flex justify-content-between mb-3">
      <h2>Your Courses</h2>
      <a href="/courses/create" class="btn btn-primary">Add New Course</a>
    </div>

    <table class="table" border="1" cellpadding="10">
      <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Duration</th>
        <th>View</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>
      @foreach($courses as $c)
        <tr>
          <td>{{ $c->title }}</td>
          <td>{{ $c->description }}</td>
          <td>{{ $c->duration }}</td>
          <td><a href="/courses/{{ $c->id }}/students" class="btn btn-secondary">View</a></td>
          <td><a href="/courses/{{ $c->id }}/edit" class="btn btn-primary">Edit</a></td>
          <td>
            <form action="/courses/{{ $c->id }}" method="POST">@csrf @method('DELETE')
              <button type="submit" class="btn btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </table>

    <a href="/dashboard" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>