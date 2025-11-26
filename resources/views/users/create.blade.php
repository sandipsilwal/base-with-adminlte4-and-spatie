@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="container-fluid">
  @include('partials._flash')

  <div class="card">
    <div class="card-header"><h5>Create User</h5></div>

    <form action="{{ route('users.store') }}" method="POST">
      @csrf
      <div class="card-body">

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name') }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" value="{{ old('email') }}" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input name="password_confirmation" type="password" required class="form-control" />
        </div>

        <div class="mb-3">
          <label class="form-label">Roles</label>
          <div class="row">
            @foreach($roles as $role)
              <div class="col-md-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}">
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
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>
@endsection
