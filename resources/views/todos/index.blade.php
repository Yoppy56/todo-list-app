@extends('layouts.main')

@section('title', 'Daftar ToDo')

@section('content')
<div class="container py-4">
  <h2 class="mb-4">📋 Daftar ToDo</h2>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('todos.create') }}" class="btn btn-primary mb-3">+ Tambah ToDo</a>

  <table class="table table-bordered table-striped shadow-sm rounded" id="todoTable">
    <thead class="table-dark">
      <tr>
        <th>Judul</th>
        <th>Keterangan</th>
        <th>Status</th>
        <th>Tanggal Selesai</th>
        <th>Terakhir Diedit</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($todos as $todo)
        <tr id="todo-{{ $todo->id }}">
          <td>{{ $todo->title }}</td>
          <td>{{ $todo->description }}</td>
          <td class="status">
            @if ($todo->is_done)
              <span class="badge bg-success">Selesai</span>
            @else
              <span class="badge bg-warning text-dark">Belum</span>
            @endif
          </td>
          <td class="completed">{{ $todo->completed_at_formatted }}</td>
          <td class="updated">{{ $todo->updated_at_formatted }}</td>
          <td class="text-center">
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-sm toggle-btn {{ $todo->is_done ? 'btn-warning' : 'btn-success' }}" data-id="{{ $todo->id }}">
                {{ $todo->is_done ? 'Batalkan' : 'Selesaikan' }}
              </button>
              <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-info text-white">Edit</a>
              <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">Belum ada ToDo.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- ✅ Script real-time update --}}
<script>
  document.querySelectorAll('.toggle-btn').forEach(button => {
    button.addEventListener('click', function() {
      const id = this.dataset.id;
      const row = document.getElementById(`todo-${id}`);

      fetch(`/todos/${id}/toggle`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          const statusCell = row.querySelector('.status');
          const completedCell = row.querySelector('.completed');
          const updatedCell = row.querySelector('.updated');
          const button = row.querySelector('.toggle-btn');

          if (data.is_done) {
            statusCell.innerHTML = '<span class="badge bg-success">Selesai</span>';
            button.textContent = 'Batalkan';
            button.classList.remove('btn-success');
            button.classList.add('btn-warning');
          } else {
            statusCell.innerHTML = '<span class="badge bg-warning text-dark">Belum</span>';
            button.textContent = 'Selesaikan';
            button.classList.remove('btn-warning');
            button.classList.add('btn-success');
          }

          completedCell.textContent = data.completed_at;
          updatedCell.textContent = data.updated_at;
        }
      });
    });
  });
</script>
@endsection
