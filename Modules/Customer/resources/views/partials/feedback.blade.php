@if (session('status'))
    <div class="customer-alert customer-alert--success customer-alert--dismissible" role="status">
        <i class="fas fa-check-circle" aria-hidden="true"></i>
        <div>{{ session('status') }}</div>
        <button type="button" class="customer-alert__close" data-dismiss="alert" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="customer-alert customer-alert--danger" role="alert" aria-live="polite">
        <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
        <div>
            <strong>Please correct the following information:</strong>
            <ul class="customer-alert__list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
