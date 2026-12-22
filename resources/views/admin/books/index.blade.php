<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Books - Paper Trail Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            Paper Trail Books Admin
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Books</h2>

        <a href="{{ route('admin.books.create') }}" class="btn btn-success">
            + Add New Book
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td>{{ $books->firstItem() + $loop->index }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->category?->name ?? 'No Category' }}</td>
                                <td>Rs. {{ number_format((float) $book->price, 2) }}</td>
                                <td>{{ $book->stock }}</td>
                                <td>
    @if($book->status === 'available')
        <span class="badge bg-success">Available</span>
    @else
        <span class="badge bg-secondary">Hidden</span>
    @endif
</td>

                                <td>
                                    <form action="{{ route('admin.books.toggle-status', $book) }}"
      method="POST"
      class="d-inline">

    @csrf
    @method('PATCH')

    @if($book->status === 'available')
        <button type="submit" class="btn btn-sm btn-warning">
            Hide
        </button>
    @else
        <button type="submit" class="btn btn-sm btn-success">
            Unhide
        </button>
    @endif

</form>
                                    <a href="{{ route('admin.books.edit', $book) }}"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('admin.books.destroy', $book) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this book?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No books found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $books->links('pagination::bootstrap-5') }}

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-outline-secondary mt-3">
                Back to Dashboard
            </a>

        </div>
    </div>

</div>

</body>
</html>
