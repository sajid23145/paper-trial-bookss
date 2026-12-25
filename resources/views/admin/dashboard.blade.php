<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard - Paper Trail Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">

        <span class="navbar-brand fw-bold">
            Paper Trail Books Admin
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="btn btn-light btn-sm">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container py-5">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h2>Welcome, {{ auth()->user()->name }}!</h2>

            <p class="text-muted">
                You are successfully logged in.
            </p>

            <p>
                <strong>Email:</strong> {{ auth()->user()->email }}
            </p>

            <p>
                <strong>Role:</strong>
                <span class="badge bg-success">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>

        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
    <a href="{{ route('admin.books.index') }}"
       class="btn btn-success mt-3">
        Manage Books
    </a>
@endif
 @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
    <a href="{{ route('admin.categories.index') }}"
       class="btn btn-success mt-3">
        Manage categories
    </a>
@endif
@if(auth()->user()->isAdmin() || auth()->user()->isStaff())
    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
    Manage Orders
</a>
@endif

        @if(auth()->user()->isAdmin())
    <a href="{{ route('admin.staff.index') }}"
       class="btn btn-success mt-3">
        Manage Staff Accounts
    </a>
@endif
    </div>

</div>

</body>
</html>
