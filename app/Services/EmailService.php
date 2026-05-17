<?php
// app/Services/EmailService.php
namespace App\Services;

use App\Models\Attendee;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class EmailService
{
    private function mailer(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = env('MAIL_HOST', 'smtp.hostinger.com');
        $mail->SMTPAuth   = true;
        $mail->Username   = env('MAIL_USERNAME', 'noreply@arifsiddikm.com');
        $mail->Password   = env('MAIL_PASSWORD', '');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = (int) env('MAIL_PORT', 465);
        $mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@arifsiddikm.com'), env('MAIL_FROM_NAME', 'TiketAcara'));
        $mail->CharSet    = 'UTF-8';
        $mail->isHTML(true);
        return $mail;
    }

    /** Notifikasi order baru ke admin */
    public function sendNewOrderToAdmin(Order $order): void
    {
        try {
            $mail = $this->mailer();
            $adminEmail = config('midtrans.admin_email');
            $mail->addAddress($adminEmail, 'Admin TiketAcara');
            $mail->Subject = '[Order Baru] ' . $order->order_number . ' - ' . $order->buyer_name;
            $mail->Body    = view('emails.admin-new-order', compact('order'))->render();
            $mail->send();
        } catch (\Throwable $e) {
            Log::warning('sendNewOrderToAdmin: ' . $e->getMessage());
        }
    }

    /** Konfirmasi pesanan ke buyer */
    public function sendOrderReceived(Order $order): void
    {
        try {
            $mail = $this->mailer();
            $mail->addAddress($order->buyer_email, $order->buyer_name);
            $mail->Subject = 'Pesanan Diterima - ' . $order->order_number . ' | TiketAcara';
            $mail->Body    = view('emails.order-received', compact('order'))->render();
            $mail->send();
        } catch (\Throwable $e) {
            Log::warning('sendOrderReceived: ' . $e->getMessage());
        }
    }

    /** Email pembayaran berhasil + QR code tiket + PDF attachment */
    public function sendPaymentSuccess(Order $order): void
    {
        try {
            $mail = $this->mailer();
            $mail->addAddress($order->buyer_email, $order->buyer_name);
            $mail->Subject = '✅ Pembayaran Berhasil! Tiket Anda - ' . $order->order_number . ' | TiketAcara';
            $mail->Body    = view('emails.payment-success', compact('order'))->render();

            // Attach PDF ticket
            try {
                $pdfService = new \App\Services\TicketPdfService();
                $pdfPath = $pdfService->generate($order);
                $fullPath = storage_path('app/public/' . $pdfPath);
                if (file_exists($fullPath)) {
                    $mail->addAttachment($fullPath, 'Tiket-' . $order->order_number . '.pdf');
                }
            } catch (\Throwable $pe) {
                Log::warning('PDF attach gagal: ' . $pe->getMessage());
            }

            $mail->send();
        } catch (\Throwable $e) {
            Log::warning('sendPaymentSuccess: ' . $e->getMessage());
        }
    }

    /** Notifikasi ke admin bahwa bukti TF diupload */
    public function sendTransferProofNotification(Order $order): void
    {
        try {
            $mail = $this->mailer();
            $adminEmail = config('midtrans.admin_email');
            $mail->addAddress($adminEmail, 'Admin TiketAcara');
            $mail->Subject = '[Bukti TF] Order ' . $order->order_number . ' - ' . $order->buyer_name;
            $mail->Body    = view('emails.transfer-proof-admin', compact('order'))->render();
            $mail->send();
        } catch (\Throwable $e) {
            Log::warning('sendTransferProofNotification: ' . $e->getMessage());
        }
    }
}
