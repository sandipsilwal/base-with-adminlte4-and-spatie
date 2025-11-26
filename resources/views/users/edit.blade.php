@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="container-fluid">
  @include('partials._flash')

  <div class="card">
    <div class="card-header"><h5>Edit User</h5></div>

    <form action="{{ route('users.update', $user) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="card-body">

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name', $user->name) }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
          <input name="password" type="password" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input name="password_confirmation" type="password" class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Roles</label>
          <div class="row">
            @foreach($roles as $role)
              <div class="col-md-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}"
                    {{ in_array($role->id, old('roles', $userRoleIds ?? [])) ? 'checked' : '' }}>
                  <label class="form-check-label" for="role_{{ $role->id }}">
                    {{ $role->name }} (Level {{ $role->level }})
                  </label>
                </div>
              </div>
            @endforeach
          </div>
        </div>

      </div>

      <div class="card-footer text-end">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
