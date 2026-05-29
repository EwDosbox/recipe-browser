@extends('layouts.app')

@section('content')
    <h1>{{ $recipe->title }}</h1>
    <p>Owner: {{ $recipe->user->name }}</p>
@endsection