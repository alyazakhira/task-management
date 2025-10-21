@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register') }}">@csrf
      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif
      <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
      <div class="mb-3"><label for="password_confirmation">Confirm Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
      </div>
      <div class="mb-3"><button class="btn btn-primary">Register</button></div>
    </form>
  </div>
</div>
@endsection
