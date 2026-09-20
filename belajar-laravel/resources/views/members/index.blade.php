@extends('layouts.app')

@section('title', 'Data Member')

@section('content')
   <body style="background-color: #bf6d2e;"> 
    <h2>Data Member</h2>

    <ul>
        @foreach($members as $member)
            <li>{{ $member }}</li>
        @endforeach
    </ul>
@endsection