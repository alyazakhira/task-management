@extends('layouts.app')
@section('content')
<h2>Create User</h2>
<form method="POST" action="{{ route('admin.users.store') }}">@csrf
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Role</label>
    <select name="role" class="form-control">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
  <div class="mb-3"><label for="password_confirmation">Confirm Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required></div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection
