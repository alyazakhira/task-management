@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between">
  <h3>Users</h3>
  <a href="{{ url('/admin/users/create') }}" class="btn btn-primary">Create User</a>
</div>

<table class="table table-bordered mt-3">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($users as $user)
      <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>
          <a href="{{ url('/admin/users/' . $user->id . '/edit') }}" class="btn btn-sm btn-info">Edit</a>
          <form method="POST" action="{{ url('/admin/users/' . $user->id) }}" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $users->links() }}
@endsection
