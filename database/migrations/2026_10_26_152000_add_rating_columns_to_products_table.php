<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'rating_average')) {
                $table->decimal('rating_average', 3, 2)->default(0)->index()->after('is_featured');
            }
            if (! Schema::hasColumn('products', 'rating_count')) {
                $table->unsignedInteger('rating_count')->default(0)->index()->after('rating_average');
            }
        });

        // Seed / sync any existing approved reviews
        $approvedStats = DB::table('product_reviews')
            ->where('status', 'approved')
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->selectRaw('product_id, COUNT(*) as review_count, AVG(rating) as avg_rating')
            ->get();

        foreach ($approvedStats as $stat) {
            DB::table('products')
                ->where('id', $stat->product_id)
                ->update([
                    'rating_average' => round((float) $stat->avg_rating, 2),
                    'rating_count' => (int) $stat->review_count,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'rating_count')) {
                $table->dropColumn('rating_count');
            }
            if (Schema::hasColumn('products', 'rating_average')) {
                $table->dropColumn('rating_average');
            }
        });
    }
};
