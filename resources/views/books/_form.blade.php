{{-- Shared by create + edit. $book is null when creating. --}}
<div class="form-grid">
    <div class="form-cover">
        @if ($book && $book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="form-cover__img">
        @else
            <div class="cover-placeholder cover-placeholder--lg">&#128214;</div>
        @endif
        <label>{{ $book ? 'New cover photo (leave empty to keep this one)' : 'Cover photo' }}
            <input type="file" name="cover" accept="image/*">
        </label>
        @error('cover')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label>Title
            <input type="text" name="title" value="{{ old('title', $book?->title) }}"
                @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Author
            <input type="text" name="author" value="{{ old('author', $book?->author) }}"
                @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="grid">
            <div>
                <label>Year
                    <input type="number" name="year" value="{{ old('year', $book?->year) }}"
                        @error('year') aria-invalid="true" @enderror>
                </label>
                @error('year')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label>Category
                    <select name="category_id">
                        <option value="">-- Choose a category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                @error('category_id')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
</div>
