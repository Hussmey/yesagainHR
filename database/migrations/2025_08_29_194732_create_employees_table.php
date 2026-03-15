<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('employee_number', 30)->unique();
            $table->string('position')->nullable();
            $table->enum('department', ['Atelier','IT','HR','Logistique', 'Marketing'])->nullable();
            $table->enum('contract_type', ['CDI','CDD','Stage','Alternance','Freelance'])->default('CDI');
            $table->date('hire_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('salary_base', 10, 2)->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->enum('site', ['Toulouse','Dubai','UK'])->nullable();
            $table->enum('status', ['active','suspended','terminated'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('employees');
    }
};
