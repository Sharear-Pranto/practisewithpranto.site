@if (session('success'))
    <div class="alert alert-ok" role="status">
        <svg class="ic"><use href="#i-check"/></svg>
        <div>{{ session('success') }}</div>
        <button type="button" class="alert-close" aria-label="Dismiss" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-err" role="alert">
        <svg class="ic"><use href="#i-alert"/></svg>
        <div>
            @if ($errors->count() > 1)<strong>Please check the following:</strong>@endif
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif