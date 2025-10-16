<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher</title>
</head>
<body>
    <h1>This the teacher</h1>
   <div>
     <a href="{{ url('/') }}">Home</a>
     <a href="{{ url('/teacher') }}">Teacher</a>
     <a href="{{ url('/student') }}">Student</a>
     <a href="{{ url('/activity') }}">Activity</a>
     <a href="{{ url('/studentact') }}">Student Activity</a>
   </div>

   @php
    use App\Models\Teacher;
    $teachers = Teacher::all();
@endphp

<table border="1">
    <thead>
        <tr>


            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Subject</th>

        </tr>
    </thead>
    <tbody>
        @foreach($teachers as $teacher)
            <tr>
                <th>{{ $teacher->id }}</th>
                <td>{{ $teacher->fname }}</td>
                <td>{{ $teacher->lname }}</td>
                <td>{{ $teacher->subject }}</td>

            </tr>
        @endforeach
    </tbody>
</table>


</body>
</html>
