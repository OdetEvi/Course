<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Employer;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
+        // Create employers table if it doesn't already exist
            Schema::create('employers', function (Blueprint $table) {
                $table->id();
                $table->string('company_name');
                $table->foreignIdFor(User::class)
                    ->nullable()
                    ->constrained();
                $table->timestamps();
            });
        

        // Add employer relation to existing jobs table
        Schema::table('jobs', function (Blueprint $table) {
            $table->foreignIdFor(Employer::class)
                ->nullable()
                ->constrained()
                ->after('id');
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Drop the foreign key and column if they exist
            $table->dropConstrainedForeignIdFor(Employer::class);
        });

        Schema::dropIfExists('employers');
    }
};
