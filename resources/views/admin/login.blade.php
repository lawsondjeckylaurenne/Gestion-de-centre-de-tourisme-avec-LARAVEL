@extends('navbar.model')

@section('content')
<form action="{{ route('admin.login.submit') }}" method="post">
    @csrf
    <div class="contient">
        <p class="heading">Login in</p>
        <div class="box">
            <p>Email</p>
            <div>
                <input type="email" name="email" id="email" placeholder="Enter Your Email">
            </div>
        </div>
        <div class="box">
            <p>Password</p>
            <div>
                <input type="password" name="password" id="password" placeholder="Enter Your Password">
            </div>
        </div>
        <button class="loginBtn">Login</button>
    </div>
</form>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@endsection
