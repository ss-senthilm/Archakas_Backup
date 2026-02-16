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
        Schema::create('serviceproviders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provider_id')->nullable();
            $table->index('provider_id');
            $table->foreign('provider_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('provider_type');
            $table->string('name_as_per_institution')->nullable();
            $table->string('type')->nullable(); //vadakalai_thenkalai_vaikanasam_pancharathram //gothiram_soothiram
            $table->boolean('own_business')->nullable(); //1 is Yes, 0 is No
            $table->string('business_name')->nullable();
            $table->text('business_details')->nullable();
            $table->mediumText('photo')->charset('binary')->nullable(); // MEDIUMBLOB
            $table->mediumText('business_photo')->charset('binary')->nullable(); // MEDIUMBLOB
            $table->longText('business_related_video')->charset('binary')->nullable(); // MEDIUMBLOB
            $table->string('gst_number')->nullable();
            $table->string('business_started_year')->nullable();
            $table->boolean('door_delivery')->nullable(); //1 is Yes, 0 is No
            $table->string('mobile_number')->nullable();
            $table->string('aadhar_number')->nullable();
            $table->mediumText('aadhar_image')->charset('binary')->nullable(); // MEDIUMBLOB
            $table->text('origin_details')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('door_number')->nullable();
            $table->string('street_name')->nullable();
            $table->string('nearby_landmark')->nullable();
            $table->string('district_ward')->nullable();
            $table->string('village_city')->nullable();
            $table->string('pincode')->nullable();
            $table->string('postbox_number')->nullable();
            $table->string('institution_name_and_city')->nullable();
            $table->text('institution_address')->nullable();
            $table->string('institution_studies_start_year')->nullable();
            $table->string('institution_studies_completed_year')->nullable();
            $table->string('gurunathar_name')->nullable();
            $table->string('gurunathar_contact_number')->nullable();
            $table->string('institute_provided_certificate_name')->nullable();
            $table->mediumText('institute_certificate')->charset('binary')->nullable();
            $table->string('permanent_appointment_details_in_temple_and_years')->nullable();
            $table->string('temporary_appointment_details_in_temple_and_years')->nullable();
            $table->text('recruitment_details_nithya_naimithya_temple_urchava_pooja')->nullable();
            $table->text('feedback')->nullable();
            $table->string('work_type')->nullable();
            $table->text('work_address')->nullable();
            $table->string('grandfather_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->integer('is_approved')->default('0'); //0=>Pending for Approval, 1=>Approved, 2=>Rejected
            $table->unsignedBigInteger('approved_rejected_by_id')->nullable(); //Approved Rejected By
            $table->index('approved_rejected_by_id');
            $table->foreign('approved_rejected_by_id')->references('id')->on('users')->onDelete('cascade');
            $table->dateTime('approved_rejected_on')->nullable(); //0=>Pending for Approval, 1=>Approved, 2=>Rejected
            $table->boolean('is_active')->default('1'); //0=>Inactive, 1=>Active
            $table->unsignedBigInteger('created_by_id');
            $table->index('created_by_id');
            $table->unsignedBigInteger('updated_by_id');
            $table->index('updated_by_id');
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serviceproviders');
    }
};
