
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Paper Trail Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Edit Book</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.books.update', $book) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Book Title</label>
                    <input type="text" name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $book->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author"
                           class="form-control @error('author') is-invalid @enderror"
                           value="{{ old('author', $book->author) }}" required>
                    @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $book->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" min="0"
                           name="price" class="form-control"
                           value="{{ old('price', $book->price) }}" required>
                    @error('price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" min="0"
                           name="stock" class="form-control"
                           value="{{ old('stock', $book->stock) }}" required>
                    @error('stock')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Cover Image</label>

                    @if($book->cover_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                 alt="{{ $book->title }}"
                                 style="width: 150px; height: 180px; object-fit: cover;"
                                 class="rounded border">
                        </div>
                    @else
                        <p class="text-muted">No cover image uploaded.</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Replace Cover Image (Optional)</label>
                    <input type="file"
                           name="cover_image"
                           class="form-control @error('cover_image') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        JPG, JPEG, PNG or WebP. Maximum 2 MB.
                        Leave empty to keep the current image.
                    </small>

                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Update Book
                </button>

                <a href="{{ route('admin.books.index') }}"
                   class="btn btn-secondary">Cancel</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
