<?php
// app/Services/MidtransService.php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function requestSnapToken(Order $order): array
    {
        try {
            $riplabsUrl = config('midtrans.riplabs_snaptoken_url');
            $riplabsKey = config('midtrans.riplabs_key');

            // Prefix HARUS 'TIKETACARA' agar Riplabs routing di Payment.php
            // mengenali dan meneruskan callback + finish ke domain tiketacara
            $midtransOrderId = 'TIKETACARA-' . $order->order_number . '-' . time();

            $namaProduk = $order->items->map(fn($i) => $i->ticket_name . ' - ' . $i->event_title)->implode(', ');
            if (empty(trim($namaProduk))) {
                $namaProduk = 'Tiket Event';
            }

            // Kirim sebagai MULTIPART FORM DATA (array langsung ke CURLOPT_POSTFIELDS)
            // BUKAN http_build_query — sesuai contoh cURL dari Riplabs
            $postFields = [
                'key'         => $riplabsKey,
                'order_id'    => $midtransOrderId,
                'total_harga' => (string)(int) $order->total,
                'nama'        => $order->buyer_name,
                'email'       => $order->buyer_email,
                'notelp'      => $order->buyer_phone ?? '0',
                'namaproduk'  => substr($namaProduk, 0, 255),
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $riplabsUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_POSTFIELDS     => $postFields, // array = multipart/form-data
            ]);

            $responseRaw = curl_exec($ch);
            $httpCode    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError   = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Log::error('MidtransService cURL error: ' . $curlError);
                return ['success' => false, 'message' => 'Koneksi ke payment gateway gagal: ' . $curlError];
            }

            Log::info('Riplabs response', ['http_code' => $httpCode, 'body' => $responseRaw]);

            $data = json_decode($responseRaw, true);

            // Response sukses: { "status": true, "snaptoken": "xxx..." }
            if (!empty($data['snaptoken'])) {
                $order->update(['midtrans_order_id' => $midtransOrderId]);
                return [
                    'success'           => true,
                    'snap_token'        => $data['snaptoken'],
                    'midtrans_order_id' => $midtransOrderId,
                ];
            }

            $errMsg = $data['message'] ?? $data['error'] ?? ('HTTP ' . $httpCode . ': ' . $responseRaw);
            Log::error('Riplabs snap token failed', ['data' => $data]);
            return ['success' => false, 'message' => 'Gagal mendapatkan snap token: ' . $errMsg];

        } catch (\Throwable $e) {
            Log::error('MidtransService exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()];
        }
    }
}
