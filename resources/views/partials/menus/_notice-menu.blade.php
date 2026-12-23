{{-- Shudhu employee role er bell: nijer notice --}}
<div class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px position-relative"
    data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
    {!! getIcon('notification-bing', 'fs-2') !!}
    <span id="notificationsIcon"></span>
</div>
<div class="menu menu-sub menu-sub-dropdown menu-column w-350px w-lg-375px" data-kt-menu="true">
    <h3 class="fw-semibold px-8 py-4 border-bottom mb-0">Notice</h3>
    <div class="scroll-y mh-325px px-8" id="announcement_notifications_list"></div>
</div>

@push('scripts')
<script>
function updateNotificationBadge()
{
    let total = window.announcementNotificationCount || 0;
    $('#notificationsIcon').html(total > 0
        ? '<span class="badge badge-circle badge-danger position-absolute top-0 start-100 translate-middle animation-blink">' + total + '</span>'
        : '');
}
</script>
@endpush

@include('partials/menus/_notice-script')
