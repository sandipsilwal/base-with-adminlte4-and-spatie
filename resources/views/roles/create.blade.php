@extends('layouts.app')

@section('title', 'Create Role')

@section('content')
<div class="container-fluid">
  @include('partials._flash')

  <div class="card">
    <div class="card-header">
      <h5 class="card-title mb-0">Create Role</h5>
    </div>

    <form action="{{ route('roles.store') }}" method="POST">
      @csrf
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name') }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Priority/Rank</label>
          <input name="level" type="number" min="0" value="{{ old('level', 0) }}" required class="form-control" />
          <small class="text-muted">Higher number = Lower priority</small>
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
                              class="form-check-input"
                              id="perm_{{ $permission->id }}"
                          />
                          <label class="form-check-label" for="perm_{{ $permission->id }}">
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
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>
@endsection
