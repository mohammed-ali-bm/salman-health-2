<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Cards</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .cards-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            width: 300px;
        }

        .card img {
            max-width: 100%;
            height: auto;
        }

        .card-info {
            margin-top: 10px;
        }

        .actions {
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 10px;
        }

        .btn-test {
            background-color: #2196F3;
        }
    </style>
</head>

<body>
    <h1>Student Cards</h1>

    <div class="actions">
        <a href="{{ url('/generate-cards') }}" class="btn">Generate All Cards</a>
        <a href="{{ url('/generate-cards?test=1') }}" class="btn btn-test">Test Card Generation</a>
        <a href="{{ url('/generate-cards?debug=1') }}" class="btn" style="background-color: #FF9800;">Debug Info</a>
    </div>

    @if (count($students) === 0)
        <p>No student cards have been generated yet. Click "Generate All Cards" to create them or "Test Card Generation"
            to create just one card.</p>
    @else
        <h2>Generated Cards ({{ count($students) }})</h2>
        <div class="cards-container">
            @foreach ($students as $student)
                <div class="card">
                    <img src="{{ asset($student->card_src) }}" alt="Card for {{ $student->name_en }}">
                    <div class="card-info">
                        <p><strong>Name:</strong> {{ $student->name_en }}</p>
                        <p><strong>Card ID:</strong> {{ $student->card_id }}</p>
                        <a href="{{ url('/student-card/' . $student->id) }}" target="_blank">View Full Size</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</body>

</html>
