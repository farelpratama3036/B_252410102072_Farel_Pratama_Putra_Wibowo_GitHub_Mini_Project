@csrf
<label>Judul</label>
<input type="text" name="title" value="{{ old('title', $project->title ?? '') }}" required>

<label>Deskripsi</label>
<textarea name="description" rows="5" required>{{ old('description', $project->description ?? '') }}</textarea>

<label>Kategori</label>
<input type="text" name="category" value="{{ old('category', $project->category ?? '') }}" required>

<label>Budget (Rp)</label>
<input type="number" name="budget" min="0" value="{{ old('budget', isset($project) ? (int) $project->budget : '') }}" required>

<label>Batas lelang</label>
<input type="datetime-local" name="deadline"
       value="{{ old('deadline', isset($project) ? $project->deadline->format('Y-m-d\TH:i') : '') }}" required>

@foreach ($errors->all() as $error)
    <p class="error">{{ $error }}</p>
@endforeach

<button type="submit">Simpan</button>