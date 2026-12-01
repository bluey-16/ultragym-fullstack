<?php

namespace App\Services\Testing;

use App\Models\Device;
use App\Services\HardwareService;
use Exception;

class HardwareSimulationService
{
    protected $hardwareService;

    public function __construct(HardwareService $hardwareService)
    {
        $this->hardwareService = $hardwareService;
    }

    /**
     * Simulate a card scan at a specific device.
     */
    public function simulateScan(string $deviceId, string $cardId)
    {
        $device = Device::where('id', $deviceId)->orWhere('serial_number', $deviceId)->first();

        if (!$device) {
            throw new Exception("Simulated Device not found: $deviceId");
        }

        // Call the actual Access Validation Engine
        return $this->hardwareService->validateAccess($device, $cardId);
    }

    /**
     * Simulate a biometric scan (Mocked as a hash).
     */
    public function simulateBiometric(string $deviceId, string $fingerprintHash)
    {
        // For our MVP, we treat biometric hash same as a credential payload
        return $this->simulateScan($deviceId, $fingerprintHash);
    }
}
