@extends('layouts.app')

@section('content')
<h2>Ubah Proyek</h2>
<form method="POST" action="{{ route('projects.update', $project) }}">
    @method('PUT')
    @include('projects._form')
</form>
@endsection