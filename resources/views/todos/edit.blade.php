@extends('layouts.main')

@section('title', 'Edit ToDo')

@section('content')
<div class="container py-4">
  <h2>Edit ToDo</h2>

  <form action="{{ route('todos.update', $todo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="title" class="form-label">Judul</label>
      <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $todo->title) }}" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Keterangan</label>
      <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $todo->description) }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
