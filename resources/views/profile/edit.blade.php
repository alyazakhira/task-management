@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Edit Profile</div>
  <div class="card-body">
    <form method="POST" action="{{ route('profile.update') }}">
      @csrf @method('PUT')
      <div class="mb-3">
        <label>Name</label>
        <input name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>New Password (leave empty to keep current)</label>
        <input type="password" name="password" class="form-control">
      </div>
      <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@endsection
