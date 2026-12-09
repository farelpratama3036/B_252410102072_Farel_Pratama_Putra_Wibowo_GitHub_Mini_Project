@extends('layouts.app')

@section('content')
@php
    $isOwner = auth()->id() === $project->client_id;
    $canBid = auth()->user()->role === 'developer'
        && $project->status === 'open'
        && $project->deadline->isFuture()
        && ! $project->bids->contains('developer_id', auth()->id());
@endphp

<h2>{{ $project->title }}</h2>
<p>{{ $project->description }}</p>
<p>
    Kategori: {{ $project->category }} |
    Budget: Rp {{ number_format($project->budget, 0, ',', '.') }} |
    Batas: {{ $project->deadline->format('d M Y H:i') }} |
    Status: <strong>{{ $project->status }}</strong>
</p>
<p>Klien: {{ $project->client->name }}</p>

@if ($isOwner)
    <a href="{{ route('projects.edit', $project) }}">Ubah</a>
    <form method="POST" action="{{ route('projects.destroy', $project) }}" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit">Hapus</button>
    </form>
@endif

@foreach ($errors->all() as $error)
    <p class="error">{{ $error }}</p>
@endforeach

<h3>Penawaran ({{ $project->bids->count() }})</h3>
@forelse ($project->bids as $bid)
    <div style="border:1px solid #ccc; padding:.75rem; margin-bottom:.5rem;">
        <strong>{{ $bid->developer->name }}</strong>:
        Rp {{ number_format($bid->price, 0, ',', '.') }}, {{ $bid->duration_days }} hari
        [{{ $bid->status }}]
        <p>{{ $bid->proposal }}</p>

        @if ($isOwner && $project->status === 'open')
            <form method="POST" action="{{ route('bids.accept', $bid) }}">
                @csrf
                @method('PATCH')
                <button type="submit">Pilih sebagai pemenang</button>
            </form>
        @endif

        @if (auth()->id() === $bid->developer_id && $project->status === 'open')
            <form method="POST" action="{{ route('bids.destroy', $bid) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Tarik penawaran</button>
            </form>
        @endif
    </div>
@empty
    <p>Belum ada penawaran.</p>
@endforelse

@if ($canBid)
    <h3>Ajukan Penawaran</h3>
    <form method="POST" action="{{ route('bids.store', $project) }}">
        @csrf
        <label>Harga (Rp)</label>
        <input type="number" name="price" min="0" value="{{ old('price') }}" required>

        <label>Durasi pengerjaan (hari)</label>
        <input type="number" name="duration_days" min="1" value="{{ old('duration_days') }}" required>

        <label>Proposal</label>
        <textarea name="proposal" rows="4" required>{{ old('proposal') }}</textarea>

        <button type="submit">Kirim Penawaran</button>
    </form>
@endif

<p><a href="{{ route('projects.index') }}">&laquo; Kembali</a></p>
@endsection