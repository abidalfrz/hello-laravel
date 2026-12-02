<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $Title }}</title>

    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 32px;
            background-color: white;
            border-radius: 8px;
        }

        h1 {
            color: #d62828;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>{{ $Message }}</h1>

        <p>{{ $Name }}</p>
        <p>{{ $NRP }}</p>
    </main>
</body>
</html>