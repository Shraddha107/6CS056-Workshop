<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>
    <h1>Course Details</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Code:</strong> {{ $course->code }}</p>
    <p><strong>Title:</strong> {{ $course->title }}</p>
    <p><strong>Credits:</strong> {{ $course->credits }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>
    <br><br>
    <a href="/courses">Back to Courses</a>
</body>
</html>