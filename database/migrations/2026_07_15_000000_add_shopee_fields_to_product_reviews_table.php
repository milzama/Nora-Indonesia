<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure Dummy Shopee User exists
        $exists = DB::table('users')->where('email', 'shopee@terracotta.com')->exists();
        if (!$exists) {
            DB::table('users')->insert([
                'name' => 'Shopee Customer',
                'email' => 'shopee@terracotta.com',
                'password' => Hash::make('shopee12345'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('product_reviews', function (Blueprint $table) {
            $table->string('source')->default('website')->after('id');
            $table->string('reviewer_name')->nullable()->after('user_id');
            $table->text('seller_response')->nullable()->after('comment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_reviews', function (Blueprint $table) {
            $table->dropColumn(['source', 'reviewer_name', 'seller_response']);
        });
    }
};
