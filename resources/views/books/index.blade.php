
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Paper Trail Books | Online Bookstore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f7f4;
            color: #252525;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #eee;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: #253d32;
        }

        .hero {
            background: #253d32;
            color: white;
            padding: 65px 0;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 700;
        }

        .hero p {
            color: #d7e2d9;
            max-width: 560px;
            line-height: 1.8;
        }

        .catalogue {
            padding: 55px 0;
        }

        .book-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 12px;
            height: 100%;
            overflow: hidden;
            transition: 0.25s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        }

        .book-cover {
            height: 185px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e9e2d5, #d6dfd5);
            color: #253d32;
        }

        .book-cover span {
            font-size: 55px;
        }

        .book-details {
            padding: 20px;
        }

        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            min-height: 48px;
        }

        .book-author {
            color: #777;
            font-size: 13px;
        }

        .category {
            display: inline-block;
            background: #edf3ee;
            color: #315b40;
            font-size: 11px;
            padding: 6px 10px;
            border-radius: 30px;
            font-weight: 600;
        }

        .book-price {
            color: #253d32;
            font-weight: 700;
            font-size: 19px;
        }

        .stock {
            font-size: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        footer {
            background: #253d32;
            color: #d7e2d9;
            padding: 25px 0;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand brand" href="{{ route('books.index') }}">
                Paper Trail Books
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto">

<li class="nav-item">
    <a class="nav-link" href="{{ route('cart.index') }}">
        🛒 Cart
        <span class="badge bg-success">
            {{ array_sum(session('cart', [])) }}
        </span>
    </a>
</li>

                    <li class="nav-item">
                        <a class="nav-link active"
                           href="{{ route('books.index') }}">
                            Catalogue
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="badge bg-light text-dark mb-3">
                        Welcome to Paper Trail Books
                    </span>

                    <h1>Discover Your Next Favourite Book.</h1>

                    <p class="mt-3 mb-0">
                        Explore our collection of fiction, technology,
                        business, science and many more books.
                        Find something interesting to read today.
                    </p>

                </div>

            </div>
        </div>
    </section>


    <!-- Catalogue -->
    <section class="catalogue">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center mb-4">

                <div>
                    <h2 class="section-title mb-1">
                        Our Book Collection
                    </h2>

                    <p class="text-muted mb-0">
                        Explore books from different categories.
                    </p>
                </div>

                <span class="badge bg-success fs-6 mt-3 mt-md-0">
                    {{ $books->total() }} Books Found
                </span>

            </div>

<!-- Search and Category Filter -->
<form action="{{ route('books.index') }}"
      method="GET"
      class="bg-white p-3 rounded-3 border mb-4">

    <div class="row g-3 align-items-end">

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Search Books
            </label>

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by title or author..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">
                Select Category
            </label>

            <select name="category_id" class="form-select">

                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">

            <button type="submit" class="btn btn-success flex-grow-1">
                Search
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </div>

    </div>

</form>

            <div class="row g-4">

                @forelse($books as $book)

                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                        <div class="book-card">

                            <!-- Book Cover Placeholder -->
                            <div class="book-cover">
                                <span>📚</span>
                            </div>


                            <div class="book-details">

                                <span class="category">
                                    {{ $book->category?->name ?? 'Uncategorized' }}
                                </span>

                                <h5 class="book-title mt-3">
                                    {{ $book->title }}
                                </h5>

                                <p class="book-author mb-3">
                                    By {{ $book->author }}
                                </p>

                                <div class="d-flex justify-content-between
                                            align-items-center">

                                    <span class="book-price">
                                        Rs. {{ number_format((float) $book->price, 0) }}
                                    </span>

                                    @if($book->stock > 0)
                                        <span class="stock text-success">
                                            In Stock
                                        </span>
                                    @else
                                        <span class="stock text-danger">
                                            Out of Stock
                                        </span>
                                    @endif

                                </div>

                                <hr>

                                <div class="d-flex justify-content-between
                                            align-items-center">

                                    <small class="text-muted">
                                        Available: {{ $book->stock }}
                                    </small>

                                    <small class="text-muted">
                                        #{{ $book->id }}
                                    </small>

                                </div>

<form action="{{ route('cart.add', $book) }}" method="POST">
    @csrf

    <input type="hidden" name="quantity" value="1">

    <button type="submit"
            class="btn btn-success w-100 mt-3"
            @disabled($book->stock < 1)>
        @if($book->stock > 0)
            Add to Cart
        @else
            Out of Stock
        @endif
    </button>
</form>


                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No books found in the catalogue.
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="mt-4 d-flex justify-content-center">
            {{ $books->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p class="mb-1">
                &copy; {{ date('Y') }} Paper Trail Books.
            </p>

            <small>
                All catalogue records displayed here are generated
                sample data for demonstration purposes.
            </small>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
