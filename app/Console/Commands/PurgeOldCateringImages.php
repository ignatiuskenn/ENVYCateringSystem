<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PurgeOldCateringImages extends Command
{
    /**
     * The console command endpoint token name used to trigger the task.
     */
    protected $signature = 'storage:purge-old-catering-images';

    /**
     * The descriptive summary visible within the terminal console helper menus.
     */
    protected $description = 'Safely purges historical customer receipts, rider delivery proofs, and admin refund images older than 30 days to free up storage.';

    /**
     * Execute the console command safely with explicit timestamp-free execution rules.
     */
    public function handle()
    {
        // Define our explicit 30-day dynamic timeline window barrier boundary
        $cutoffDate = \Carbon\Carbon::now()->subDays(30);
        $purgedFilesCount = 0;

        $this->info('🚀 Initializing Ila Anju 30-Day Safe Storage Purge Engine...');

        // =========================================================================
        // 💳 DIRECTORY 1: SAFELY CLEAN SECTOR 'receipts/' (CUSTOMER GCASH SLIPS)
        // =========================================================================
        $oldPayments = \App\Models\Payment::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['verified', 'rejected', 'refunded'])
            ->whereNotNull('receipt_image')
            ->where('receipt_image', '!=', 'purged_to_save_space.jpg')
            ->get();

        foreach ($oldPayments as $payment) {
            $filePath = $payment->receipt_image;
            
            if (str_contains($filePath, 'receipts/') && \Storage::disk('public')->exists($filePath)) {
                \Storage::disk('public')->delete($filePath);
                $purgedFilesCount++;
            }
            
            // 🔒 DISABLE TIMESTAMPS: Protects the payment row updated_at column from changing
            $payment->timestamps = false;
            $payment->update([
                'receipt_image' => 'purged_to_save_space.jpg'
            ]);
        }

        // =========================================================================
        // 🛵 DIRECTORY 2 & 3: SAFELY CLEAN SECTOR 'delivery_proofs/' & 'refunds/'
        // =========================================================================
        $oldOrders = \App\Models\Order::where('updated_at', '<', $cutoffDate)
            ->whereIn('order_status', ['completed', 'cancelled', 'rejected'])
            ->where(function($query) {
                $query->whereNotNull('delivery_receipt_image')
                      ->orWhereNotNull('refund_receipt_image');
            })
            ->get();

        foreach ($oldOrders as $order) {
            // Check & wipe rider proof-of-delivery photos inside 'delivery_proofs/' folder
            if ($order->delivery_receipt_image && str_contains($order->delivery_receipt_image, 'delivery_proofs/')) {
                if (\Storage::disk('public')->exists($order->delivery_receipt_image)) {
                    \Storage::disk('public')->delete($order->delivery_receipt_image);
                    $purgedFilesCount++;
                }
                $order->delivery_receipt_image = 'purged_to_save_space.jpg';
            }

            // Check & wipe admin refund receipts inside 'refunds/' folder
            if ($order->refund_receipt_image && str_contains($order->refund_receipt_image, 'refunds/')) {
                if (\Storage::disk('public')->exists($order->refund_receipt_image)) {
                    \Storage::disk('public')->delete($order->refund_receipt_image);
                    $purgedFilesCount++;
                }
                $order->refund_receipt_image = 'purged_to_save_space.jpg';
            }

            // 🔒 DISABLE TIMESTAMPS: Freeze the order row updated_at column in place permanently!
            $order->timestamps = false;
            $order->save();
        }

        $this->info("✨ Success! Storage purge complete. Safely removed {$purgedFilesCount} old asset images.");
        return \Illuminate\Console\Command::SUCCESS;
    }
}
