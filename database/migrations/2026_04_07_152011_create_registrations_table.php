<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reg_no', 30)->unique();
            $table->string('name', 150);
            $table->string('name_bn', 150)->nullable();
            $table->string('father_name', 150)->nullable();
            $table->string('mother_name', 150)->nullable();
            $table->enum('class_group', ['Science', 'Arts', 'Commerce', 'Other'])->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('latest_qualification', 50)->nullable(); // স্কুল, কলেজ
            $table->year('passing_year')->nullable();
            $table->string('batch', 50)->nullable();
            $table->string('current_profession', 200)->nullable();
            $table->string('current_employer', 200)->nullable();
            $table->string('mobile', 15);
            $table->string('email', 150)->nullable();
            $table->string('nid', 20)->nullable();
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->string('district', 100)->nullable();
            $table->string('upazila', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('photo_path', 500)->nullable();
            $table->string('photo_url', 500)->nullable();
            $table->enum('tshirt_size', ['S', 'M', 'L', 'XL', 'XXL', 'XXXL'])->default('M');
            $table->tinyInteger('accompany_count')->default(0);
            $table->decimal('registration_fee', 8, 2)->default(600.00);
            $table->enum('payment_method', ['bkash', 'nagad', 'rocket', 'bank', 'cash'])->default('bkash');
            $table->string('payment_trx_id', 50)->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'verified', 'rejected'])->default('pending');
            $table->decimal('payment_amount', 8, 2)->nullable();
            $table->dateTime('payment_date')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('passing_year');
            $table->index('payment_status');
            $table->index('mobile');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
