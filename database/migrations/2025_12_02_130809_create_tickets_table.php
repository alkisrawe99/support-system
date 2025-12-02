<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connections = [
            'tech_mysql',
            'billing_mysql',
            'product_mysql',
            'general_mysql',
            'feedback_mysql'
        ];

        foreach ($connections as $conn) {
            Schema::connection($conn)->create('tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_number')->unique();
                $table->string('name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('subject');
                $table->text('message');
                $table->string('ticket_type');
                $table->string('status')->default('Open');
                $table->json('admin_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        $connections = [
            'tech_mysql',
            'billing_mysql',
            'product_mysql',
            'general_mysql',
            'feedback_mysql'
        ];

        foreach ($connections as $conn) {
            Schema::connection($conn)->dropIfExists('tickets');
        }
    }
};
