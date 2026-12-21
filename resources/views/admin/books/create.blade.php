<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Add New Book - Paper Trail Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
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

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-4">Add New Book</h3>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.books.store') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Book Title</label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title') }}"
                                   placeholder="Enter book title"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Author Name</label>

                            <input type="text"
                                   name="author"
                                   class="form-control"
                                   value="{{ old('author') }}"
                                   placeholder="Enter author name"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>

                            <select name="category_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price (Rs.)</label>

                                <input type="number"
                                       name="price"
                                       class="form-control"
                                       value="{{ old('price') }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock Quantity</label>

                                <input type="number"
                                       name="stock"
                                       class="form-control"
                                       value="{{ old('stock') }}"
                                       min="0"
                                       required>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Save Book
                        </button>

                        <a href="{{ route('admin.books.index') }}"
                           class="btn btn-outline-secondary w-100 mt-2">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
