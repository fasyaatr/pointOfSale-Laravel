@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')
    <div class="class">
        <div class="card-body">
            Welcome to POS Aplication, <strong class="capitalize">{{ auth()->user()->name }}</strong>
        </div>
    </div>
@endsection