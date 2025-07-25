<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Models\Report;
use App\Notifications\InitialContactReminder;
use App\Notifications\WeeklyFollowupReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckLeadReminders extends Command
{
    protected $signature = 'leads:check-reminders';
    protected $description = 'Check for leads that need reminder notifications';
    
    private Carbon $now;

    public function handle()
    {
        $this->now = Carbon::now('America/New_York');
        
        $this->checkInitialContactReminders();
        $this->checkWeeklyFollowupReminders();
        
        $this->info('Reminder check completed successfully.');
    }
    
    protected function checkInitialContactReminders(): void
    {
        $this->logSectionStart('Initial Contact Reminders');
        
        Lead::with('realtor')
            ->where('lead_status', 'Assigned')
            ->whereNotNull(['appoint_time', 'realtor_id'])
            ->whereDoesntHave('reports', fn($q) => $q->where('report_type', 'initial_contact'))
            ->chunkById(100, function ($leads) {
                $this->info("Processing batch of {$leads->count()} leads");
                
                foreach ($leads as $lead) {
                    $this->processInitialContactReminder($lead);
                }
            });
    }
    
    protected function processInitialContactReminder(Lead $lead): void
    {
        try {
            $appointTime = Carbon::parse($lead->appoint_time, 'America/New_York');
            $reminderTime = $appointTime->addHours(12);
            
            if ($this->now->lessThan($reminderTime)) {
                return;
            }
            
            $this->logLeadProcessing($lead->id, [
                'Appoint Time' => $appointTime,
                'Reminder Time' => $reminderTime
            ]);
            
            if (!$this->validateRealtor($lead)) {
                return;
            }
            
            $lead->realtor->notify(new InitialContactReminder($lead));
            $this->info("Notification dispatched for lead ID: {$lead->id}");
            
        } catch (\Exception $e) {
            $this->logError($lead->id, $e);
        }
    }
    
    protected function checkWeeklyFollowupReminders(): void
    {
        $this->logSectionStart('Weekly Follow-up Reminders');
        
        Lead::with(['realtor', 'reports'])
            ->where('lead_status', 'Assigned')
            ->whereNotNull('realtor_id')
            ->whereHas('reports', fn($q) => $q->where('report_type', 'initial_contact'))
            ->whereDoesntHave('reports', fn($q) => $q
                ->where('report_type', 'subsequent_contact')
                ->where('created_at', '>=', $this->now->copy()->subDays(7))
            )
            ->chunkById(100, function ($leads) {
                $this->info("Processing batch of {$leads->count()} leads");
                
                foreach ($leads as $lead) {
                    $this->processWeeklyFollowupReminder($lead);
                }
            });
    }
    
    protected function processWeeklyFollowupReminder(Lead $lead): void
    {
        try {
            $lastReport = $this->getLastRelevantReport($lead);
            $daysSinceReport = $this->now->diffInDays($lastReport->created_at);
            
            if ($daysSinceReport < 7) {
                return;
            }
            
            $this->logLeadProcessing($lead->id, [
                'Last Report Date' => $lastReport->created_at,
                'Days Since Report' => $daysSinceReport
            ]);
            
            if (!$this->validateRealtor($lead)) {
                return;
            }
            
            $lead->realtor->notify(new WeeklyFollowupReminder($lead));
            $this->info("Weekly follow-up dispatched for lead ID: {$lead->id}");
            
        } catch (\Exception $e) {
            $this->logError($lead->id, $e);
        }
    }
    
    protected function getLastRelevantReport(Lead $lead): Report
    {
        return $lead->reports()
            ->whereIn('report_type', ['initial_contact', 'subsequent_contact'])
            ->latest()
            ->firstOrFail();
    }
    
    protected function validateRealtor(Lead $lead): bool
    {
        if (!$lead->realtor) {
            $this->error("No realtor found for lead ID: {$lead->id}");
            return false;
        }
        
        if (empty($lead->realtor->email)) {
            $this->error("No email for realtor ID: {$lead->realtor->id}");
            return false;
        }
        
        return true;
    }
    
    protected function logSectionStart(string $section): void
    {
        $this->info("\n=== {$section} ===");
        Log::info($section);
    }
    
    protected function logLeadProcessing(int $leadId, array $context = []): void
    {
        $this->info("Processing lead ID: {$leadId}");
        Log::info("Processing lead {$leadId}", $context);
    }
    
    protected function logError(int $leadId, \Exception $e): void
    {
        $this->error("Error processing lead ID: {$leadId} - {$e->getMessage()}");
        Log::error("Lead processing error for {$leadId}", ['error' => $e]);
    }
}