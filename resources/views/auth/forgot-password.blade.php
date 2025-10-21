@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Reset Password</h2>
    <form method="POST" action="{{ route('password.email') }}">@csrf
      <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" required></div>
      <div class="mb-3"><button class="btn btn-primary">Send reset link</button></div>
    </form>
  </div>
</div>
@endsection
