<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Rental</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        header {
            background: #1a6b3c;
            color: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 20px;
            font-weight: 600;
        }

        header a {
            color: white;
            font-size: 14px;
            text-decoration: none;
            opacity: 0.85;
        }

        header a:hover {
            opacity: 1;
        }

        .container {
            max-width: 560px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 24px;
            color: #1a6b3c;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #555;
        }

        select,
        input[type="datetime-local"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: #fafafa;
        }

        select:focus,
        input:focus {
            outline: none;
            border-color: #1a6b3c;
            background: white;
        }

        .error {
            color: #e53e3e;
            font-size: 12px;
            margin-top: 4px;
        }

        .rate-hint {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 13px;
            color: #166534;
            margin-bottom: 18px;
            display: none;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #1a6b3c;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #155c33;
        }
    </style>
</head>

<body>

    <header>
        <h1>🏓 Pickleball Court Rental</h1>
        <a href="{{ route('rentals.index') }}">← Back to list</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>New Rental</h2>

            @if($errors->any())
                <div
                    style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:18px;font-size:13px">
                    <ul style="padding-left:16px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.store') }}">
                @csrf

                
                <div class="form-group">
                    <label>Player</label>
                    <div style="padding:10px 12px; background:#f0fdf4; border:1px solid #bbf7d0;
                border-radius:6px; font-size:14px; color:#166534; font-weight:600;">
                        {{ Auth::user()->name }}
                    </div>
                </div>

                <div class="form-group">
                    <label>Court</label>
                    <select name="court_id" id="court_select" required onchange="showRate(this)">
                        <option value="">— Select court —</option>
                        @foreach($courts as $court)
                            <option value="{{ $court->id }}" data-rate="{{ $court->rate_per_hour }}"
                                data-type="{{ $court->type }}" {{ old('court_id') == $court->id ? 'selected' : '' }}>
                                {{ $court->name }} — ₱{{ number_format($court->rate_per_hour, 2) }}/hr ({{ $court->type }})
                            </option>
                        @endforeach
                    </select>
                    @error('court_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="rate-hint" id="rate-hint">
                    💡 Rate: <strong id="rate-text"></strong> per hour
                </div>

                <div class="form-group">
                    <label>Rental Start</label>
                    <input type="datetime-local" name="rental_start" value="{{ old('rental_start') }}" required>
                    @error('rental_start') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Rental End</label>
                    <input type="datetime-local" name="rental_end" value="{{ old('rental_end') }}" required>
                    @error('rental_end') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-submit">Book Court</button>
            </form>
        </div>
    </div>

    <script>
        function showRate(select) {
            const opt = select.options[select.selectedIndex];
            const rate = opt.getAttribute('data-rate');
            const hint = document.getElementById('rate-hint');
            const text = document.getElementById('rate-text');
            if (rate) {
                text.textContent = '₱' + parseFloat(rate).toFixed(2);
                hint.style.display = 'block';
            } else {
                hint.style.display = 'none';
            }
        }
    </script>

</body>

</html>