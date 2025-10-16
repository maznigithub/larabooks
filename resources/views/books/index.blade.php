<h1>Books List</h1>
<p>Welcome to the books index page!</p>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clifford: '#da373d',
                    }
                }
            }
        }
    </script>
</head>
 
<body class="p-4"> 
@if (session('success'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif
<h1 class="font-bold border-b-gray-300 border-b pb-2 mb-3"> 
        Books
    </h1> 
    <ul> 
        @foreach ($books as $book) 
            <li>{{ $book->title }}</li> 
        @endforeach 
    </ul> 
    @include('books.create') 
</body> 
 
</html> 