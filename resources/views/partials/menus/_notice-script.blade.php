{{-- Announcement notice: list, count ar popup. updateNotificationBadge() age define thakte hobe --}}
@push('scripts')
<script>
function announcementNotifications()
{
    $.getJSON("{{ route('my.notices') }}", function (data) {
        let list = $('#announcement_notifications_list').empty();

        $.each(data.items, function (key, item) {
            let link = $('<a class="d-flex flex-stack py-3"></a>').attr('href', item.url);
            let text = $('<div class="me-2"></div>');
            $('<div class="fs-6 text-gray-800"></div>').toggleClass('fw-bold', item.new).text(item.title).appendTo(text);
            $('<div class="text-gray-500 fs-7"></div>').text(item.date).appendTo(text);
            link.append(text);
            if (item.new) {
                link.append('<span class="badge badge-danger">New</span>');
            }
            list.append(link);
        });

        if (!data.items.length) {
            list.html('<div class="text-center text-muted py-5">No Notice</div>');
        }

        // Notun notice asle ekbar popup
        let before = window.announcementNotificationCount;
        if (data.unread > 0 && (before === undefined || data.unread > before) && window.toastr) {
            toastr.info('You have ' + data.unread + ' new notice', 'New Notice');
        }

        window.announcementNotificationCount = data.unread;
        updateNotificationBadge();
    });
}

announcementNotifications();
setInterval(announcementNotifications, 30000);
</script>
@endpush
