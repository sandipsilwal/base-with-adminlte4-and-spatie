@extends('layouts.app')

@section('title', 'Create Permission')

@section('content')
<div class="container-fluid">
  @include('partials._flash')

  <div class="card">
    <div class="card-header"><h5 class="mb-0">Create Permission</h5></div>

    <form action="{{ route('permissions.store') }}" method="POST">
      @csrf
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input name="name" value="{{ old('name') }}" required class="form-control" />
        </div>
<!-- 
        <div class="mb-3">
          <label class="form-label">Guard Name</label>
          <input name="guard_name" value="{{ old('guard_name', 'web') }}" required class="form-control" />
        </div> -->
      </div>

      <div class="card-footer text-end">
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>
@endsection
