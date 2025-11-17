<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
  <div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
      <h2>Teacher Dashboard</h2>
      <a href="/logout" class="btn btn-danger">Logout</a>
    </div>

    <h4>Welcome, {{ auth()->user()->name }}</h4>
    @php
      $totalCourses = \App\Models\Courses::where('teacher_id', auth()->id())->count();
      $totalEnrollments = \App\Models\Enrollment::whereIn('course_id', \App\Models\Courses::where('teacher_id', auth()->id())->pluck('id'))->count();
    @endphp

    <div class="row">
      <div class="col-md-4">
        <div class="card text-center shadow">
          <div class="card-body">
            <h5>Total Courses</h5>
            <h2>{{ $totalCourses }}</h2>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center shadow">
          <div class="card-body">
            <h5>Total Enrollments</h5>
            <h2>{{ $totalEnrollments }}</h2>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4"><a href="/courses" class="btn btn-primary">Manage Courses</a></div>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>