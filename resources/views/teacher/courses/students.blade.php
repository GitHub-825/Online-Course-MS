<!doctype html>
<html>

<head>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-light">
  <div class="container">
    <h2>Students Enrolled in {{ $course->title }}</h2>
    @if($students->count() == 0)
    <p>No students enrolled yet</p> @else
      <table class="table" border="1" cellpadding="10">
        <tr>
          <th>Students Name</th>
          <th>Email</th>
          <th>Enrolled at</th>
        </tr>
        @foreach($students as $enroll)
          <tr>
            <td>{{ $enroll->student->name }}</td>
            <td>{{ $enroll->student->email }}</td>
            <td>{{ $enroll->created_at }}</td>
          </tr>
        @endforeach
      </table>
    @endif
    <a href="/courses" class="btn btn-secondary">Back to courses</a>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>