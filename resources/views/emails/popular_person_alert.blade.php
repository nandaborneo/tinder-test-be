<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Popular person alert</title>
</head>
<body>
    <h1>Popular person alert</h1>
    <p>The following person has surpassed the like threshold:</p>
    <ul>
        <li><strong>Name:</strong> {{ $person->name }}</li>
        <li><strong>Age:</strong> {{ $person->age }}</li>
        <li><strong>Location:</strong> {{ $person->location }}</li>
        <li><strong>Likes:</strong> {{ $person->like_count }}</li>
    </ul>
    <p>Please review and take any necessary actions.</p>
</body>
</html>