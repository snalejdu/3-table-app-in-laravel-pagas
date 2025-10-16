<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
</head>
<body>
    <h1>This the activity</h1>
   <div>
     <a href="{{ url('/') }}">Home</a>
     <a href="{{ url('/teacher') }}">Teacher</a>
     <a href="{{ url('/student') }}">Student</a>
     <a href="{{ url('/activity') }}">Activity</a>
     <a href="{{ url('/studentact') }}">Student Activity</a>
   </div>
   @php
    use App\Models\Activity;
    $activities = Activity::all();
@endphp

<table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Title</th>
            <th>Description</th>

        </tr>
    </thead>
    <tbody>
        @foreach($activities as $activity)
            <tr>
                <td>{{ $activity->id }}</td>
                <td>{{ $activity->title }}</td>
                <td>{{ $activity->description }}</td>

            </tr>
        @endforeach
    </tbody>
</table>



</body>
</html>
