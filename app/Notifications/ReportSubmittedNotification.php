<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'report_id' => $this->report->id,
            'report_type' => $this->report->report_type,
            'reason' => $this->report->reason,
            'reporter_name' => $this->report->reporter->name,
            'message' => 'A new ' . $this->report->report_type .
                ' report has been submitted.',
            'url' => route('admin.reports.show', $this->report->id),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Suspicious Listing Report')
            ->greeting('Hello Administrator,')
            ->line('A customer has submitted a new report.')
            ->line('Report type: ' . $this->report->report_type)
            ->line('Reason: ' . $this->report->reason)
            ->line('Submitted by: ' . $this->report->reporter->name)
            ->action(
                'Review Report',
                route('admin.reports.show', $this->report->id)
            )
            ->line('Please review this report as soon as possible.');
    }
}
