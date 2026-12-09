@extends('layouts.app')

@section('content')
<h2>Pasang Proyek Baru</h2>
<form method="POST" action="{{ route('projects.store') }}">
    @include('projects._form')
</form>
@endsection