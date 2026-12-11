<section class="panel form-panel">
    <form action="{{ $formAction }}" method="POST">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="form-field">
            <label for="name">Department name</label>
            <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $department->name) }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="500">{{ old('description', $department->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-actions">
            <button class="button" type="submit">Save department</button>
            <a class="button button-secondary" href="{{ route('departments.index') }}">Cancel</a>
        </div>
    </form>
</section>
