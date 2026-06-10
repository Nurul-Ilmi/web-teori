<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-bottom: 1px solid #e2e8f0;
        }
        .card-custom {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }
        .table {
            vertical-align: middle;
        }
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem;
        }
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .badge-role {
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-admin { background-color: #e0e7ff; color: #4338ca; }
        .badge-user { background-color: #f1f5f9; color: #475569; }
        .btn-delete {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-delete:hover { background-color: #dc2626; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="#">WebApps</a>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold small text-dark">{{ Auth::user()->name }}</div>
                    <span class="badge-role {{ Auth::user()->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-2 fw-medium">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="mb-4">
            <h4 class="fw-bold m-0">Overview Data</h4>
            <p class="text-muted small">Kelola dan lihat hak akses data berdasarkan role akun kamu.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 small shadow-sm mb-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table m-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Item Tugas</th>
                            <th class="text-end">Aksi Otorisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-muted fw-medium">#001</td>
                            <td class="fw-semibold text-dark">Sistem Autentikasi & Otorisasi Laravel 11</td>
                            <td class="text-end">
                                @can('delete-data')
                                    <form action="{{ route('data.delete', 1) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete shadow-sm">Delete Data</button>
                                    </form>
                                @else
                                    <span class="badge bg-light text-secondary border rounded-2 px-2.5 py-1.5 small">
                                        🔒 Admin Only
                                    </span>
                                @endcan
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>