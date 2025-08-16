@extends('layout.layout')

@section('title')
Login
@endsection

@section('body')

<form action="{{ route('verify') }}" method="POST">
    @csrf
    <label for="email">Email: </label>
    <input type="email" name="email" id="email">
    <label for="password">Password: </label>
    <input type="password" name="password" id="password">
    <button>Login</button>
</form>

@endsection