<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
</head>
<body>
    <h1>This the student</h1>
   <div>
     <a href="{{ url('/') }}">Home</a>
     <a href="{{ url('/teacher') }}">Teacher</a>
     <a href="{{ url('/student') }}">Student</a>
     <a href="{{ url('/activity') }}">Activity</a>
     <a href="{{ url('/studentact') }}">Student Activity</a>
   </div>

   @php
    use App\Models\Student;
    $students = Student::all();
@endphp
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            <tr>

                <td>{{ $student->id }}</td>
                <td>{{ $student->fname }}</td>
                <td>{{ $student->lname }}</td>

            </tr>
        @endforeach
    </tbody>
</table>


</body>
</html>
