<?php

namespace App\Console\Commands;

use App\Models\CampaignEmail;
use App\Mail\CampaignEmailMailable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendCampaignEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:send-campaigns';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled campaign emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $emails = CampaignEmail::where('status', 'scheduled')
            ->where('schedule_time', '<=', now())
            ->get();

        $this->info("Found {$emails->count()} emails to send.");

        foreach ($emails as $email) {
            try {
                Mail::to($email->email)->send(new CampaignEmailMailable($email));
                
                $email->update([
                    'status' => 'sent', 
                    'updated_at' => now()
                ]);
                
                $this->info("Sent email to: {$email->email}");
            } catch (\Exception $e) {
                $email->update([
                    'status' => 'failed',
                    'updated_at' => now()
                ]);
                
                Log::error("Failed to send campaign email ID {$email->id}: " . $e->getMessage());
                $this->error("Failed to send to: {$email->email}");
            }
        }
    }
}
