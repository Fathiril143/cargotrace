<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('sender_name', 120)->nullable()->after('destination_location_id');
            $table->string('sender_phone', 40)->nullable()->after('sender_name');
            $table->text('sender_address')->nullable()->after('sender_phone');

            $table->string('recipient_name', 120)->nullable()->after('sender_address');
            $table->string('recipient_phone', 40)->nullable()->after('recipient_name');
            $table->text('recipient_address')->nullable()->after('recipient_phone');

            $table->string('service_type', 30)->default('REGULAR')->after('cargo_type');
            $table->string('dimensions_cm', 60)->nullable()->after('volume_m3');

            $table->string('invoice_number', 40)->nullable()->unique()->after('shipment_number');
            $table->decimal('base_rate', 14, 2)->default(0)->after('dimensions_cm');
            $table->decimal('insurance_fee', 14, 2)->default(0)->after('base_rate');
            $table->decimal('tax_amount', 14, 2)->default(0)->after('insurance_fee');
            $table->decimal('total_amount', 14, 2)->default(0)->after('tax_amount');

            $table->string('payment_method', 30)->default('TRANSFER')->after('total_amount');
            $table->string('payment_status', 20)->default('UNPAID')->index()->after('payment_method');
            $table->dateTime('paid_at')->nullable()->after('payment_status');
            $table->string('public_token', 64)->nullable()->unique()->after('paid_at');
        });

    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropUnique(['public_token']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'sender_name',
                'sender_phone',
                'sender_address',
                'recipient_name',
                'recipient_phone',
                'recipient_address',
                'service_type',
                'dimensions_cm',
                'invoice_number',
                'base_rate',
                'insurance_fee',
                'tax_amount',
                'total_amount',
                'payment_method',
                'payment_status',
                'paid_at',
                'public_token',
            ]);
        });
    }
};
