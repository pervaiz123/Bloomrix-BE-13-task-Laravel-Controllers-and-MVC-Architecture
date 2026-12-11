<section class="panel form-panel">
    <form action="{{ $formAction }}" method="POST">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="form-field">
            <label for="name">Employee name</label>
            <input id="name" name="name" type="text" maxlength="120" value="{{ old('name', $employee->name) }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="190" value="{{ old('email', $employee->email) }}" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id" required>
                <option value="">Select a department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) old('department_id', $employee->department_id) === (string) $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('department_id')<p class="field-error">{{ $message }}</p>@enderror
            @if ($departments->isEmpty())
                <p class="field-hint">Create a department before adding an employee.</p>
            @endif
        </div>

        <div class="form-actions">
            <button class="button" type="submit" @disabled($departments->isEmpty())>Save employee</button>
            <a class="button button-secondary" href="{{ route('employees.index') }}">Cancel</a>
        </div>
    </form>
</section>
