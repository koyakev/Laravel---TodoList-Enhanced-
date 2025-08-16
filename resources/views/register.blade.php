@extends('layout.layout')

@section('title')
Register
@endsection

@section('body')

<form action="{{ route('store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name">
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email">
    </div>
    <div>
        <label for="department">Department:</label>
        <select name="department">
            <option value=1>IT</option>
            <option value=2>Admin</option>
        </select>
    </div>
    <div>
        <label for="position">Position:</label>
        <input type="position" name="position" id="position">
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password">
    </div>
    <div>
        <label for="level">Level:</label>
        <select name="level">
            <option>L1</option>
            <option>L2</option>
            <option>L3</option>
        </select>
    </div>
    <button>Register</button>
</form>

@endsection