@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')
<div class="container-fluid">
  @include(' partials._flash')

  <div class="card">
    <div class="card-header"><h5 class="mb-0">Edit Permission</h5></div>

    <form action="{{ route('permissions.update', $permission) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name', $permission->name) }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Guard Name</label>
          <input name="guard_name" value="{{ old('guard_name', $permission->guard_name) }}" required class="form-control" />
        </div>
      </div>

      <div class="card-footer text-end">
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
