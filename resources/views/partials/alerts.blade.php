@if(session('success'))
    <div class="alert alert-success sms-alert alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm alert-auto-dismiss" role="alert">
        <i class="ri-checkbox-circle-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1"><strong>Success:</strong> {{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger sms-alert alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm alert-auto-dismiss" role="alert">
        <i class="ri-error-warning-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1"><strong>Error:</strong> {{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning sms-alert alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm alert-auto-dismiss" role="alert">
        <i class="ri-alert-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1"><strong>Notice:</strong> {{ session('warning') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info sms-alert alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm alert-auto-dismiss" role="alert">
        <i class="ri-information-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1">{{ session('info') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger sms-alert alert-dismissible fade show shadow-sm" role="alert">
        <div class="fw-semibold mb-1"><i class="ri-alert-line me-1"></i> Please fix the following errors:</div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
