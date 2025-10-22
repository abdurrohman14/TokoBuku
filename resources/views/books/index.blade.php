<!DOCTYPE html>
<html>
    <head>
        <title>Book List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="p-4">
        <button type="button" class="btn btn-info btn-sm"><a href="{{ route('authors.top') }}" class="text-decoration-none text-white">Author</a></button>
        <button type="button" class="btn btn-success btn-sm"><a href="{{ route('ratings.create') }}" class="text-decoration-none text-white">Insert Rating</a></button>
        <h1>Book List</h1>

        <form method="GET" action="{{ route('books.index') }}" style="margin-bottom: 10px;">
             <label for="limit">List Show:</label>
            <select name="limit" id="limit" onchange="this.form.submit()">
                @foreach ([10, 20, 30, 40, 50, 60, 70, 80, 90, 100] as $value)
                    <option value="{{ $value }}" {{ request('limit', $limit) == $value ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select><br>
            <label for="search">Search :</label>
            <input type="text" name="search" placeholder="Search by title or author" value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        <table class="table table-bordered" border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Book Name</th>
                    <th>Category Name</th>
                    <th>Author</th>
                    <th>Average Rating</th>
                    <th>Voter</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $key => $book)
                    <tr>
                        <td>{{ ($books->currentPage() - 1) * $books->perPage() + $key + 1 }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->category->name }}</td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ number_format($book->ratings_avg_rating, 2) }}</td>
                        <td>{{ $book->ratings_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-2">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    </body>
</html>
