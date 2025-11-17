<!doctype html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-light">
  <div class="container">
    <h2>My Enrolled Courses</h2>
    @if($courses->count() == 0)
    <div class="alert alert-info">You have not enrolled in any course</div> @else
      <div class="row">
        @foreach($courses as $en)
          <div class="col-md-4 mb-3">
            <div class="card shadow">
              <div class="card-body">
                <h5>{{ $en->course->title }}</h5>
                <h5>{{ $en->course->description }}</h5>
                <p><strong>Duration:</strong> {{ $en->course->duration }}</p>
                <p><strong>Teacher:</strong> {{ $en->course->teacher->name }}</p>
                <a href="/unenroll/{{ $en->course_id }}" class="btn btn-danger">Unenroll</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
    <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>