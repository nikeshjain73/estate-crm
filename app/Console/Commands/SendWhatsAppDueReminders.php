<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\CallReminderDue;
use App\Services\WhatsAppReminderService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendWhatsAppDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-whatsapp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send automated in-app and WhatsApp reminders for due and overdue scheduled calls/tasks';

    /**
     * Execute the console command.
     */
    public function handle(WhatsAppReminderService $service): int
    {
        $today = Carbon::today();

        // Find pending tasks due today or earlier that still need either an in-app or WhatsApp reminder
        $tasks = Task::withoutGlobalScopes()
            ->with(['lead', 'agent'])
            ->where('is_completed', false)
            ->where(function ($q) {
                $q->where('in_app_reminded', false)
                  ->orWhere('whatsapp_reminded', false);
            })
            ->whereDate('due_date', '<=', $today)
            ->get();

        $inAppCount = 0;
        $whatsappCount = 0;

        foreach ($tasks as $task) {
            $agent = $task->agent;
            if (!$agent) {
                continue;
            }

            // 1. Send In-App Bell Notification
            if (!$task->in_app_reminded) {
                $agent->notify(new CallReminderDue($task));
                $task->in_app_reminded = true;
                $task->saveQuietly();
                $inAppCount++;
            }

            // 2. Send Free WhatsApp Reminder if configured
            if (
                !$task->whatsapp_reminded &&
                $agent->whatsapp_reminders_enabled &&
                !empty($agent->whatsapp_phone) &&
                !empty($agent->whatsapp_apikey)
            ) {
                $message = $service->buildTaskReminderMessage($task);
                $success = $service->sendMessage($agent->whatsapp_phone, $agent->whatsapp_apikey, $message);

                if ($success) {
                    $task->whatsapp_reminded = true;
                    $task->saveQuietly();
                    $whatsappCount++;
                    $this->info("WhatsApp reminder sent to {$agent->name} for task: {$task->title}");
                }
            }
        }

        $this->info("Done. Sent {$inAppCount} in-app notification(s) and {$whatsappCount} WhatsApp reminder(s).");
        return 0;
    }
}
