@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Login</h2>
    <form method="POST" action="{{ route('login') }}">@csrf
      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
      <div class="mb-3"><button class="btn btn-primary">Login</button></div>
    </form>
  </div>
</div>
@endsection
