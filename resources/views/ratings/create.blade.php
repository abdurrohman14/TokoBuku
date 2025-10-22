<!DOCTYPE html>
<html>

<head>
    <title>Insert Rating</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="p-4">
    <button type="button" class="btn btn-danger btn-sm"><a href="{{ route('books.index') }}"
            class="text-decoration-none text-white">
            << Back</a></button>
    <h1>Insert Rating</h1>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('ratings.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-2 d-flex align-items-center gap-2">
            <label for="author_id" class="form-label">Book Author :</label>
            <select id="author_id" name="author_id" class="form-select w-50" required>
                <option value="" disabled selected>-- Select Author --</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2 d-flex align-items-center gap-2">
            <label for="book_id" class="form-label">Book Name :</label>
            {{-- <select id="book_id" name="book_id" required>
            <option value="" disabled selected>-- Select Book --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
            @endforeach
        </select> --}}
            <select name="book_id" id="book_id" class="form-select w-50">
                <option value="" disabled selected>-- Select Book --</option>
            </select>
        </div>

        <div class="mb-2 d-flex align-items-center gap-2">
            <label for="rating" class="form-label">Rating (1–10):</label>
            <input type="number" id="rating" name="rating" min="1" max="10" required>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Submit</button>
    </form>
</body>
<script>
    document.getElementById('author_id').addEventListener('change', function() {
        const authorId = this.value;
        fetch(`/books-by-author/${authorId}`)
            .then(res => res.json())
            .then(data => {
                const bookSelect = document.getElementById('book_id');
                bookSelect.innerHTML = '<option value="">-- Select Book --</option>';
                data.forEach(book => {
                    bookSelect.innerHTML += `<option value="${book.id}">${book.title}</option>`;
                });
            });
    });
</script>

</html>
