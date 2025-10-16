<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
  <h1>This the home</h1>
   <div>
     <a href="{{ url('/') }}">Home</a>
     <a href="{{ url('/teacher') }}">Teacher</a>
     <a href="{{ url('/student') }}">Student</a>
     <a href="{{ url('/activity') }}">Activity</a>
     <a href="{{ url('/studentact') }}">Student Activity</a>

   </div>
</body>
</html>
