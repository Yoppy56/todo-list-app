<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - ToDo App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('todos.index') }}">📝 ToDo App</a>
    </div>
  </nav>

  <div class="container mb-5">
    @yield('content')
  </div>

  <footer class="bg-dark text-light text-center py-3 fixed-bottom">
    <small>&copy; {{ date('Y') }} To-Do APP</small>
  </footer>

  <script>
    // Menampilkan jam real-time di console (optional)
    setInterval(() => console.log(new Date().toLocaleString('id-ID')), 1000);
  </script>
</body>
</html>
