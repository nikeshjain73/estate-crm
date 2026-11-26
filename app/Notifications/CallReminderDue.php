<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Notification;

class CallReminderDue extends Notification
{
    public function __construct(
        protected Task $task,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $lead = $this->task->lead;
        $leadName = $lead ? trim("{$lead->first_name} {$lead->last_name}") : __('Contact');
        $phone = $lead?->phone ? " ({$lead->phone})" : '';

        return [
            'type' => 'call_reminder_due',
            'icon' => 'phone-call',
            'color' => 'green',
            'title' => __('Scheduled Call / Follow-Up Due'),
            'body' => __(':title — :lead:phone', [
                'title' => $this->task->title,
                'lead' => $leadName,
                'phone' => $phone,
            ]),
            'url' => $lead ? url("/leads/{$lead->id}") : url('/calendar'),
            'lead_id' => $lead?->id,
            'task_id' => $this->task->id,
        ];
    }
}

