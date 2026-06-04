<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickleball Court Rentals</title>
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

        .btn {
            padding: 8px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-white {
            background: white;
            color: #1a6b3c;
            font-weight: 600;
        }

        .btn-cancel {
            background: #e53e3e;
            color: white;
        }

        .btn-cancel:hover {
            background: #c53030;
        }

        .container {
            max-width: 1000px;
            margin: 32px auto;
            padding: 0 16px;
        }

        .alert {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: #1a6b3c;
        }

        .stat-card .label {
            font-size: 13px;
            color: #666;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        thead {
            background: #1a6b3c;
            color: white;
        }

        th,
        td {
            padding: 13px 16px;
            text-align: left;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: #d4edda;
            color: #155724;
        }

        .badge-done {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    <header>
        <h1>🏓 Pickleball Court Rental</h1>
        <div style="display:flex; align-items:center; gap:16px;">
            <span style="font-size:14px; opacity:0.85">Hi, {{ Auth::user()->name }}</span>
            <a href="{{ route('rentals.create') }}" class="btn btn-white">+ New Rental</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn" style="background:rgba(255,255,255,0.2);color:white;">Logout</button>
            </form>
        </div>
    </header>

    <div class="container">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        {{-- Stats --}}
        <div class="stats">
            <div class="stat-card">
                <div class="number">{{ $rentals->count() }}</div>
                <div class="label">Total Rentals</div>
            </div>
            <div class="stat-card">
                <div class="number">{{ $rentals->where('status', 'active')->count() }}</div>
                <div class="label">Active Now</div>
            </div>
            <div class="stat-card">
                <div class="number">₱{{ number_format($rentals->sum('total_cost'), 2) }}</div>
                <div class="label">Total Revenue</div>
            </div>
        </div>

        {{-- Table --}}
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Player</th>
                    <th>Court</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Cost</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentals as $rental)
                    <tr>
                        <td>{{ $rental->id }}</td>
                        <td>{{ $rental->player->name }}</td>
                        <td>{{ $rental->court->name }} <small style="color:#888">({{ $rental->court->type }})</small></td>
                        <td>{{ \Carbon\Carbon::parse($rental->rental_start)->format('M d, h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->rental_end)->format('M d, h:i A') }}</td>
                        <td>₱{{ number_format($rental->total_cost, 2) }}</td>
                        <td>
                            <span class="badge badge-{{ $rental->status }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                        <td>
                            @if($rental->status === 'active')
                                <form method="POST" action="{{ route('rentals.cancel', $rental->id) }}"
                                    onsubmit="return confirm('Cancel this rental?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-cancel">Cancel</button>
                                </form>
                            @else
                                <span style="color:#aaa; font-size:13px">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:#aaa; padding:32px">
                            No rentals yet. <a href="{{ route('rentals.create') }}">Create one</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</body>

</html>