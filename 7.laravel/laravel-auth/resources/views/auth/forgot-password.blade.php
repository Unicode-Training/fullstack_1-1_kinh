@extends('layouts.main')
@section('content')
<div class="mx-auto max-w-100">
    <h1 class="mb-3 font-semibold text-3xl text-center">Forgot Password</h1>
    @if (session('msg'))
    <div class="bg-amber-500 my-3 px-3 py-1">{{session('msg')}}</div>
    @endif
    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="px-3 py-1 border border-gray-200 outline-0 w-full" placeholder="Email..."/>
        </div>
        <button class="bg-green-600 px-3 py-1 w-full text-white cursor-pointer">Xác nhận</button>
        @csrf
</form>
</div>
@endsection