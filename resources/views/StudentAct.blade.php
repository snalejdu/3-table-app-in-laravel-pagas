<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Activity</title>
</head>
<body>
    <h1>This the student activity</h1>
   <div>
     <a href="{{ url('/') }}">Home</a>
     <a href="{{ url('/teacher') }}">Teacher</a>
     <a href="{{ url('/student') }}">Student</a>
     <a href="{{ url('/activity') }}">Activity</a>
     <a href="{{ url('/studentact') }}">Student Activity</a>
   </div>

  @php
    use App\Models\StudentActivity;
    $studentActivities = StudentActivity::all();
@endphp

<table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Student Id</th>
            <th>Activity Id</th>
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($studentActivities as $activity)
            <tr>
                <td>{{ $activity->id }}</td>
                <td>{{ $activity->student_id }}</td>
                <td>{{ $activity->activity_id }}</td>
                <td>{{ $activity->created_at }}</td>
                <td>{{ $activity->updated_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


</body>
</html>
