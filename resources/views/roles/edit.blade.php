@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="container-fluid">
  @include('partials._flash')

  <div class="card">
    <div class="card-header">
      <h5 class="card-title mb-0">Edit Role: {{ $role->name }}</h5>
    </div>

    <form action="{{ route('roles.update', $role) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name', $role->name) }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Level</label>
          <input name="level" type="number" min="0" value="{{ old('level', $role->level) }}" required class="form-control" />
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Permissions</label>
          <div class="row">
              @foreach($permissions as $permission)
                <div class="col-md-3">
                    <div class="form-check">
                        <input 
                            type="checkbox" 
                            name="permissions[]" 
                            value="{{ $permission->id }}"
                            @checked(in_array($permission->id, $rolePermissions))
                            class="form-check-input"
                            id="perm_{{ $permission->id }}"
                        >
                        <label for="perm_{{ $permission->id }}" class="form-check-label">
                            {{ $permission->name }}
                        </label>
                    </div>
                </div>
              @endforeach
          </div>
        </div>

      </div>

      <div class="card-footer text-end">
        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
