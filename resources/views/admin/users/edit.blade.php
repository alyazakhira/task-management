@extends('layouts.app')
@section('content')
<h2>Edit User</h2>
<form method="POST" action="{{ route('admin.users.update',$user) }}">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Name</label><input name="name" value="{{ $user->name }}" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" value="{{ $user->email }}" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Role</label>
    <select name="role" class="form-control">
      <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
      <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Password (leave blank to keep)</label><input name="password" class="form-control" type="password"></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
