<?php

namespace App\Notifications;

use App\Models\StaffRequisition;
use Illuminate\Notifications\Notification;

class StaffRequisitionNotification extends Notification
{
    public function __construct(public StaffRequisition $requisition, public string $action) // submitted | approved | rejected
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $r = $this->requisition;

        return [
            'requisition_id' => $r->id,
            'action'         => $this->action,
            'title'          => $r->number . ': ' . $r->subject,
            'message'        => $this->action === 'submitted'
                ? 'New requisition from ' . $r->employee?->employee_name . ', waiting for approval.'
                : 'Your requisition has been ' . $this->action . '.' . ($r->remarks ? ' Reason: ' . $r->remarks : ''),
            'url'            => $this->action === 'submitted'
                ? route('staff_requisitions.show', $r->id, false)
                : route('my.requisitions', [], false),
        ];
    }
}
