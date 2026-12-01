<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;

class ProcessAutomations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'automations:process';
    protected $description = 'Process all daily and event-driven gym automations';

    public function handle(AutomationService $automationService)
    {
        $this->info("Starting automation processing...");

        $this->runTask("Membership Expirations", function () use ($automationService) {
            return $automationService->processExpirations() . " memberships expired.";
        });

        $this->runTask("Freeze Resumes", function () use ($automationService) {
            return $automationService->processFreezeResumes() . " memberships resumed.";
        });

        $this->runTask("Membership Renewals", function () use ($automationService) {
            return $automationService->processRenewals() . " renewals processed.";
        });

        $this->runTask("Payment Reminders", function () use ($automationService) {
            return $automationService->processPaymentReminders() . " reminders sent.";
        });

        $this->runTask("Entitlement Resets", function () use ($automationService) {
            return $automationService->processEntitlementResets() . " memberships reset.";
        });

        $this->runTask("System Maintenance", function () use ($automationService) {
            return $automationService->performDataCleanup();
        });

        $this->info("Automation processing complete.");
    }

    protected function runTask(string $name, callable $callback)
    {
        $this->info("Running task: {$name}...");
        try {
            $output = $callback();
            $this->info("Success: {$output}");
        } catch (\Exception $e) {
            $this->error("Failed: {$e->getMessage()}");
        }
    }
}
