<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppReminderService
{
    /**
     * Send a free WhatsApp reminder message to a recipient using CallMeBot API.
     *
     * @param string $phone International phone number without + (e.g., 919876543210)
     * @param string $apiKey User's CallMeBot API key
     * @param string $message The text to send
     * @return bool
     */
    public function sendMessage(string $phone, string $apiKey, string $message): bool
    {
        // Clean phone number (strip '+', spaces, dashes)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        if (empty($cleanPhone) || empty($apiKey)) {
            Log::warning("WhatsApp reminder skipped: missing phone or apikey.");
            return false;
        }

        try {
            $url = 'https://api.callmebot.com/whatsapp.php';
            $response = Http::timeout(10)->get($url, [
                'phone' => $cleanPhone,
                'text'  => $message,
                'apikey'=> trim($apiKey),
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp reminder sent successfully to {$cleanPhone}");
                return true;
            }

            Log::error("WhatsApp reminder failed: " . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error("WhatsApp reminder exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Build reminder text for a task.
     */
    public function buildTaskReminderMessage($task): string
    {
        $leadName = $task->lead ? ($task->lead->first_name . ' ' . $task->lead->last_name) : 'Contact';
        $leadPhone = $task->lead ? $task->lead->phone : 'N/A';

        $text = "🔔 *CRM CALL REMINDER*\n\n";
        $text .= "👤 *Lead:* " . trim($leadName) . "\n";
        $text .= "📞 *Phone:* " . $leadPhone . "\n";
        $text .= "📋 *Task:* " . $task->title . "\n";
        $text .= "📅 *Due Date:* " . ($task->due_date ? $task->due_date->format('d/m/Y') : 'Today') . "\n\n";
        if (!empty($leadPhone)) {
            $cleanLeadPhone = preg_replace('/[^0-9]/', '', $leadPhone);
            $text .= "👉 Call Lead: tel:" . $cleanLeadPhone . "\n";
            $text .= "👉 WhatsApp Lead: https://wa.me/" . $cleanLeadPhone . "\n";
        }
        $text .= "\n_Sent by CodeIgnity_";

        return $text;
    }
}

