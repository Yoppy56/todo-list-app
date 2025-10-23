@extends('layouts.main')

@section('title', 'Tambah ToDo')

@section('content')
  <h2 class="mb-4">Tambah ToDo</h2>

  <form action="{{ route('todos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Batal</a>
  </form>
@endsection
