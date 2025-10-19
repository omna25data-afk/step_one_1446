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
        Schema::create('notaries', function (Blueprint $table) {
            $table->id();
            
            // المعلومات الشخصية
            $table->string('first_name');
            $table->string('second_name');
            $table->string('third_name');
            $table->string('fourth_name')->nullable();
            $table->string('family_name');
            $table->string('birth_place');
            $table->date('birth_date')->nullable();
            
            // معلومات الهوية
            $table->string('id_type');
            $table->string('id_number');
            $table->date('id_issue_date')->nullable();
            $table->string('id_issue_place');
            
            // المعلومات المهنية
            $table->string('job');
            $table->string('workplace');
            $table->string('qualification');
            $table->string('address');
            
            // مناطق الاختصاص
            $table->text('villages_coverage');
            $table->string('districts_coverage');
            
            // معلومات الاتصال
            $table->string('phone_number')->nullable();
            
            // معلومات القرار الوزاري
            $table->integer('ministerial_decision_number');
            $table->date('decision_date')->nullable();
            
            // معلومات الترخيص
            $table->integer('license_card_number')->nullable();
            $table->date('license_date')->nullable();
            $table->date('license_expiry_date')->nullable();
            
            // معلومات البطاقة الإلكترونية
            $table->integer('electronic_card_number')->nullable();
            $table->date('electronic_card_issue_date')->nullable();
            $table->date('electronic_card_expiry_date')->nullable();
            
            $table->timestamps();
            
            // إضافة فهارس لتحسين الأداء
            $table->index('id_number');
            $table->index('ministerial_decision_number');
            $table->index('license_card_number');
            $table->index('electronic_card_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notaries');
    }
};
