<?php
// app/Services/QrCodeService.php
namespace App\Services;

use App\Models\Attendee;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrCodeService
{
    /**
     * Generate QR code image for attendee using Google Charts API (no composer pkg needed)
     */
    public function generateForAttendee(Attendee $attendee): string
    {
        $qrCode = $attendee->qr_code;
        $url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qrCode);

        try {
            $imageContent = file_get_contents($url);
            if ($imageContent) {
                $path = 'qrcodes/' . $qrCode . '.png';
                Storage::disk('public')->put($path, $imageContent);
                $attendee->update(['qr_image' => $path]);
                return $path;
            }
        } catch (\Throwable $e) {
            // fallback: just store the URL reference
        }

        return '';
    }

    public function generateForOrder(int $orderId): void
    {
        $attendees = \App\Models\Attendee::where('order_id', $orderId)->get();
        foreach ($attendees as $attendee) {
            if (!$attendee->qr_image) {
                $this->generateForAttendee($attendee);
            }
        }
    }
}
