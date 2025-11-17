<!doctype html>
<html>

<head>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-light">
  <div class="container">
    <h2>Edit Course</h2>
    @if($errors->any())
      <div style="color:red">
        <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>@endif
    <form action="/courses/{{ $course->id }}" method="POST">@csrf @method('PUT')
      <div class="mb-3"><label>Course Title</label><input type="text" name="title" class="form-control"
          value="{{ $course->title }}"></div>
      <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" cols="30"
          rows="5">{{ $course->description }}</textarea></div>
      <div class="mb-3"><label>Duration</label><input type="text" name="duration" class="form-control"
          value="{{ $course->duration }}"></div>
      <div class="mb-3"><button class="btn btn-success" type="submit">Update</button></div>
    </form>
    <a href="/courses" class="btn btn-primary">Back to Courses</a>
  </div>
  <script src="/assets/BS/js/bootstrap.bundle.min.js"></script>
</body>

</html>