@props([
    'title' => 'Header Title',
    'subtitle' => 'Header Subtitle',
])

<div class="d-flex mb-4 gap-4">
    <div class="avatar avatar-md">
        <div class="avatar-initial bg-label-primary rounded-4">
            <i class="ri-information-2-line ri-30px"></i>
        </div>
    </div>
    <div>
        <h5 class="mb-0">
        <span class="align-middle">{{ $title }}</span>
        </h5>
        <span>{{ $subtitle }}</span>
    </div>
</div>