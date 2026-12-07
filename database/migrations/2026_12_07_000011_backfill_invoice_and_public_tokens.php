<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shipments')->orderBy('id')->chunkById(100, function ($shipments): void {
            foreach ($shipments as $shipment) {
                if ($shipment->invoice_number && $shipment->public_token) {
                    continue;
                }

                $invoice = $shipment->invoice_number;
                if (! $invoice) {
                    do {
                        $invoice = 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(10));
                    } while (DB::table('shipments')->where('invoice_number', $invoice)->exists());
                }

                $token = $shipment->public_token;
                if (! $token) {
                    do {
                        $token = Str::random(32);
                    } while (DB::table('shipments')->where('public_token', $token)->exists());
                }

                DB::table('shipments')->where('id', $shipment->id)->update([
                    'invoice_number' => $invoice,
                    'public_token' => $token,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Existing invoice numbers and links should remain valid on rollback.
    }
};
