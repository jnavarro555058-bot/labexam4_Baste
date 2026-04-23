<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rice Ordering and Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f7f8fc; color: #1f2937; }
        .container { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05); padding: 24px; }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 24px; }
        .nav-links a { margin-right: 16px; color: #111827; text-decoration: none; font-weight: 600; }
        .nav-links a:hover { color: #2563eb; }
        .button, button, input[type=submit] { background: #2563eb; color: white; border: none; border-radius: 8px; padding: 10px 16px; cursor: pointer; font-weight: 600; }
        .button.secondary { background: #6b7280; }
        .button.danger { background: #dc2626; }
        .button.small { padding: 8px 12px; font-size: 0.95rem; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; margin-top: 6px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f3f4f6; font-weight: 700; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.9rem; color: white; }
        .badge.pending { background: #f59e0b; }
        .badge.processing { background: #2563eb; }
        .badge.completed { background: #16a34a; }
        .badge.paid { background: #16a34a; }
        .badge.partial { background: #f59e0b; }
        .badge.unpaid { background: #ef4444; }
        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 16px; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .form-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .footer { margin-top: 40px; color: #6b7280; font-size: 0.95rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Rice Ordering and Management</h1>
                <p>Secure admin dashboard for products, orders, and payments.</p>
            </div>
            @auth
            <div class="nav-links">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('menus.index') }}">Menu</a>
                <a href="{{ route('orders.index') }}">Orders</a>
                <a href="{{ route('payments.index') }}">Payments</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="button secondary">Logout</button>
                </form>
            </div>
            @endauth
        </div>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>There were some problems with your input.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>

        <div class="footer">Powered by Laravel MVC. Manage rice products, orders, and payments in one place.</div>
    </div>
</body>
</html>
