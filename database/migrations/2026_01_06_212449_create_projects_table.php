<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            $table->string('ga4_property_id')->nullable();
            $table->string('gsc_site_url')->nullable();
            $table->string('google_ads_customer_id')->nullable();
            $table->string('keyword_com_report_url')->nullable();

            $table->boolean('show_sales_section')->default(true);
            $table->boolean('enable_google_ads')->default(false);
            $table->boolean('enable_keyword_com')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
