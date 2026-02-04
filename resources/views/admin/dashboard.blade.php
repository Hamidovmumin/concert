@extends('admin.layout')
@section('title','dashboard')

@section('content')
    <!-- Success mesajı -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <h2 class="text-center">Hi {{Auth::guard('admin')->user()->name}}, Welcome to the Dashboard</h2>
    <p class="text-center">This is the body content of your dashboard. You can add your own content here.</p>
@endsection
