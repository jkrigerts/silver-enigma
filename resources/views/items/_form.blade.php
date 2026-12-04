@csrf

<label class="field">
    <span>Nosaukums</span>
    <input type="text" name="title" value="{{ old('title', $item->title ?? '') }}">
    @error('title') <small class="error">{{ $message }}</small> @enderror
</label>

<label class="field">
    <span>Apraksts</span>
    <textarea name="description" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description') <small class="error">{{ $message }}</small> @enderror
</label>

<div class="field-row">
    <label class="field">
        <span>Kategorija</span>
        <select name="category">
            @foreach ($categories as $key => $name)
                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $name }}</option>
            @endforeach
        </select>
        @error('category') <small class="error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Atrašanas datums</span>
        <input type="date" name="found_on" value="{{ old('found_on', isset($item) ? $item->found_on->format('Y-m-d') : '') }}">
        @error('found_on') <small class="error">{{ $message }}</small> @enderror
    </label>
</div>

<label class="field">
    <span>Atrašanas vieta</span>
    <input type="text" name="location" value="{{ old('location', $item->location ?? '') }}">
    @error('location') <small class="error">{{ $message }}</small> @enderror
</label>

<label class="field">
    <span>Attēls</span>
    <input type="file" name="image">
    @error('image') <small class="error">{{ $message }}</small> @enderror
</label>
