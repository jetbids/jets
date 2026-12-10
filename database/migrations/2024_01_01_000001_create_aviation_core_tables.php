<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Jet Models (The blueprint, e.g., Gulfstream G650)
        Schema::create('jet_models', function (Blueprint $table) {
            $table->id();
            $table->string('manufacturer'); // e.g., Bombardier, Dassault
            $table->string('model_name');   // e.g., Global 7500, Falcon 8X
            $table->enum('jet_type', ['Light', 'Midsize', 'Super Midsize', 'Heavy', 'Ultra Long Range']);
            $table->integer('year_introduced')->nullable();
            $table->timestamps();
        });

        // 2. Entities (Owners: LLCs, Trusts, Individuals)
        Schema::create('entities', function (Blueprint $table) {
            $table->id();
            $table->string('entity_name'); 
            $table->enum('entity_type', ['Individual', 'LLC', 'Corporation', 'Trust', 'Partnership']);
            $table->string('country')->nullable();
            $table->string('management_company')->nullable(); 
            $table->boolean('is_known_flipper')->default(false); 
            $table->timestamps();
        });

        // 3. Jets (The physical aircraft)
        Schema::create('jets', function (Blueprint $table) {
            $table->id();
            $table->string('tail_number')->unique(); 
            $table->foreignId('model_id')->constrained('jet_models')->cascadeOnDelete();
            $table->integer('year_built');
            $table->foreignId('current_entity_id')->nullable()->constrained('entities')->nullOnDelete();
            $table->enum('status', ['Active', 'Stored', 'Maintenance', 'Scrapped'])->default('Active');
            $table->integer('total_airframe_hours')->default(0);
            $table->integer('left_engine_cycles')->default(0);
            $table->integer('right_engine_cycles')->default(0);
            $table->string('home_base_airport', 10)->nullable(); 
            $table->string('primary_operating_region')->nullable(); 
            $table->timestamps();
        });

        // 4. Registration History (Tracks tail number changes)
        Schema::create('registration_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained()->cascadeOnDelete();
            $table->string('tail_number', 20); 
            $table->string('registry_country', 3); 
            $table->date('registration_start_date');
            $table->date('registration_end_date')->nullable(); 
            $table->timestamps();
        });

        // 5. Transactions (Ownership buy/sell history)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained('jets')->cascadeOnDelete();
            $table->foreignId('previous_entity_id')->nullable()->constrained('entities')->nullOnDelete();
            $table->foreignId('new_entity_id')->constrained('entities')->cascadeOnDelete();
            $table->date('transaction_date');
            $table->decimal('price', 15, 2)->nullable(); 
            $table->string('currency', 3)->default('USD');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Flights (Movement tracking)
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained('jets')->cascadeOnDelete();
            $table->string('departure_airport', 10); 
            $table->string('arrival_airport', 10);
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time')->nullable();
            $table->string('flight_purpose')->nullable(); 
            $table->timestamps();
        });

        // 7. Jet Configurations (Interior, Wi-Fi, etc.)
        Schema::create('jet_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained()->unique()->cascadeOnDelete(); 
            $table->integer('passenger_capacity')->nullable();
            $table->string('interior_layout')->nullable(); 
            $table->string('galley_location')->nullable(); 
            $table->boolean('has_crew_rest')->default(false);
            $table->boolean('has_wifi')->default(false);
            $table->string('wifi_type')->nullable(); 
            $table->text('exterior_paint_description')->nullable();
            $table->timestamps();
        });

        // 8. Engine Programs (Maintenance enrollment)
        Schema::create('engine_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained()->cascadeOnDelete();
            $table->string('engine_model'); 
            $table->string('program_name')->nullable(); 
            $table->boolean('is_enrolled')->default(false);
            $table->enum('coverage_type', ['Gold/Comprehensive', 'Silver/Parts Only', 'Not Enrolled'])->default('Not Enrolled');
            $table->integer('left_engine_hours_since_new')->default(0);
            $table->integer('right_engine_hours_since_new')->default(0);
            $table->timestamps();
        });

        // 9. Crew Members
        Schema::create('crew_members', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->enum('role', ['Captain (PIC)', 'First Officer (SIC)', 'Flight Attendant', 'Maintenance Tech'])->nullable();
            $table->string('license_number')->nullable(); 
            $table->text('notes')->nullable(); 
            $table->timestamps();
        });

        // 10. Crew Assignments
        Schema::create('crew_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crew_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jet_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('flight_id')->nullable()->constrained()->nullOnDelete(); 
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        // 11. Maintenance Logs
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jet_id')->constrained()->cascadeOnDelete();
            $table->string('maintenance_type'); 
            $table->date('completed_date');
            $table->decimal('cost', 12, 2)->nullable();
            $table->integer('airframe_hours_at_service'); 
            $table->integer('cycles_at_service')->nullable(); 
            $table->date('next_due_date')->nullable(); 
            $table->text('facility_name')->nullable(); 
            $table->timestamps();
        });

        // 12. Watchlists (Broker alerts)
        Schema::create('watchlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->morphs('watchable'); // Polymorphic: Can watch a 'jet', an 'entity', or a 'model'
            $table->enum('alert_triggers', ['any', 'flight_anomaly', 'maintenance', 'ownership_change'])->default('any');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop in reverse order to respect foreign key constraints
        Schema::dropIfExists('watchlists');
        Schema::dropIfExists('maintenance_logs');
        Schema::dropIfExists('crew_assignments');
        Schema::dropIfExists('crew_members');
        Schema::dropIfExists('engine_programs');
        Schema::dropIfExists('jet_configurations');
        Schema::dropIfExists('flights');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('registration_history');
        Schema::dropIfExists('jets');
        Schema::dropIfExists('entities');
        Schema::dropIfExists('jet_models');
    }
};