<!DOCTYPE html>
<html>
    <head>
        <title>Top Authors</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="p-4">
        <button type="submit" class="btn btn-sm btn-danger">
            <a href="{{ route('books.index') }}" class="text-decoration-none text-white"><< Back</a>
        </button>
        <h1>Top 10 Most Famous Author</h1>

        <table class="table table-bordered w-50" border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Author Name</th>
                    <th>Voter</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($authors as $key => $author)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $author->name }}</td>
                        <td>{{ $author->voter_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
