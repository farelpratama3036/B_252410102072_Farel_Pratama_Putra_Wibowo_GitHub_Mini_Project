@extends('layouts.app')

@section('content')
<h2>Daftar Proyek</h2>

<form method="GET" action="{{ route('projects.index') }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul proyek...">
</form>

@if (auth()->user()->role === 'client')
    <p><a href="{{ route('projects.create') }}">+ Pasang proyek baru</a></p>
@endif

@forelse ($projects as $project)
    <div style="border:1px solid #ccc; padding:1rem; margin-bottom:1rem;">
        <h3><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
        <p>
            Kategori: {{ $project->category }} |
            Budget: Rp {{ number_format($project->budget, 0, ',', '.') }} |
            Batas: {{ $project->deadline->format('d M Y H:i') }}
        </p>
        <p>Klien: {{ $project->client->name }} | {{ $project->bids_count }} penawaran | Status: {{ $project->status }}</p>
    </div>
@empty
    <p>Belum ada proyek.</p>
@endforelse
@endsection