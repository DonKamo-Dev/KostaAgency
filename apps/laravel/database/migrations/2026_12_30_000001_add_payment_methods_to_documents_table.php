<?php

use App\Models\Document;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('documents', 'payment_methods')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->text('payment_methods')->nullable()->after('notes');
            });
        }

        $bills = DB::table('documents')
            ->where('type', 'bill')
            ->select(['id', 'notes', 'payment_methods'])
            ->get();

        foreach ($bills as $bill) {
            if (filled($bill->payment_methods)) {
                continue;
            }

            $rawNotes = trim((string) ($bill->notes ?? ''));
            if ($rawNotes === '') {
                DB::table('documents')
                    ->where('id', $bill->id)
                    ->update(['payment_methods' => Document::DEFAULT_PAYMENT_METHODS]);

                continue;
            }

            $lines = preg_split('/\r\n|\r|\n/', $rawNotes) ?: [];
            $paymentLines = [];
            $otherLines = [];

            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    continue;
                }

                if (
                    stripos($trimmed, 'bancolombia') !== false
                    || stripos($trimmed, 'nequi') !== false
                    || stripos($trimmed, 'cuenta de ahorro para pagos') !== false
                ) {
                    $paymentLines[] = $trimmed;
                } else {
                    $otherLines[] = $trimmed;
                }
            }

            DB::table('documents')
                ->where('id', $bill->id)
                ->update([
                    'payment_methods' => $paymentLines !== []
                        ? implode("\n", $paymentLines)
                        : Document::DEFAULT_PAYMENT_METHODS,
                    'notes' => implode("\n", $otherLines),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'payment_methods')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('payment_methods');
            });
        }
    }
};
