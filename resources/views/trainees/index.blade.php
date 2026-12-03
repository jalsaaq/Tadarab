<!DOCTYPE html>
<html>
<head>
    <title>Tadarab - Trainees</title>
</head>
<body>
    <h1>Trainee Management System</h1>

    <ul>
        @foreach($trainees as $trainee)
            <li>
                <strong>Name:</strong> {{ $trainee->name }} <br>
                <strong>ID:</strong> {{ $trainee->university_id }} <br>
                <strong>Major:</strong> {{ $trainee->major }}
            </li>
        @endforeach
    </ul>

    {{ $trainees->links() }}
</body>
</html>
