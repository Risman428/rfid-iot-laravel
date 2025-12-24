<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFID Scanner</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover { background: #f5f5f5; }
        .rfid-tag {
            font-family: monospace;
            font-weight: bold;
            color: #667eea;
        }
        .name {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🔐 RFID Scanner System</h1>

    <div class="card">
        <h2 style="margin-bottom: 20px;">📋 Daftar RFID</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>RFID Tag</th>
                    <th>Nama</th>
                    <th>Waktu Scan</th>
                </tr>
            </thead>
            <tbody>
            @forelse($rfids as $rfid)
                <tr>
                    <td>{{ $rfid->id }}</td>
                    <td class="rfid-tag">{{ $rfid->rfid_tag }}</td>
                    <td class="name">
                        {{ $rfid->name ?? '-' }}
                    </td>
                    <td>{{ \Carbon\Carbon::parse($rfid->timestamp)->format('d-m-Y H:i:s') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // auto refresh agar data dari Arduino langsung muncul
    setInterval(() => {
        location.reload();
    }, 5000);
</script>

</body>
</html>
