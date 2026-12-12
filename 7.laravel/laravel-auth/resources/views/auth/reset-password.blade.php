@extends('layouts.main')
@section('content')
<div class="mx-auto max-w-100">
    <h1 class="mb-3 font-semibold text-3xl text-center">Reset password</h1>
    @if (session('msg'))
    <div class="bg-amber-500 my-3 px-3 py-1">{{session('msg')}}</div>
    @endif
    <form method="post" action="{{route('update-password')}}">
        <input type="hidden" name="email" value="{{request()->email}}" />
        <input type="hidden" name="token" value="{{$token}}" />
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="px-3 py-1 border border-gray-200 outline-0 w-full" placeholder="Password..."/>
            @error('password')
            <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="px-3 py-1 border border-gray-200 outline-0 w-full" placeholder="Confirm Password..."/>
            @error('password_confirmation')
            <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <button class="bg-green-600 px-3 py-1 w-full text-white cursor-pointer">Reset password</button>
        @csrf
</form>
</div>
@endsection