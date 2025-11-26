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
        Schema::create('fiscal_years', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('class_id');
            $table->integer('no_of_students')->nullable();
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
        Schema::create('school_class_subjects_publication', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('school_class_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('publication_id');
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('school_class_id')->references('id')->on('school_classes')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('publication_id')->references('id')->on('publications')->onDelete('cascade');
        });
        Schema::create('book_requests', function (Blueprint $table) {
            $table->id();
            $table->date('requested_date_ad');
            $table->string('requested_date_bs');
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('publication_id');
            $table->integer('total_qty');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('publication_id')->references('id')->on('publications')->onDelete('cascade');
        });
        Schema::create('book_request_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('book_request_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('qty');
            $table->timestamps();

            $table->foreign('book_request_id')->references('id')->on('book_requests')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
        Schema::create('book_receives', function (Blueprint $table) {
            $table->id();
            $table->date('received_date_ad');
            $table->string('received_date_bs');
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('publication_id');
            $table->decimal('grand_total', 12, 2);
            $table->decimal('grand_total_after_discount', 12, 2);
            $table->integer('total_qty');
            $table->string('bill_no')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('publication_id')->references('id')->on('publications')->onDelete('cascade');
        });
        Schema::create('book_receive_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('book_receive_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('qty');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('discount_percentage', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->nullable();
            $table->decimal('total', 12, 2);
            $table->decimal('total_after_discount', 12, 2);
            $table->timestamps();

            $table->foreign('book_receive_id')->references('id')->on('book_receives')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
        Schema::create('book_returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('publication_id');
            $table->integer('total_qty');
            $table->date('return_date_ad');
            $table->string('return_date_bs');
            $table->decimal('grand_total', 12, 2);
            $table->decimal('grand_total_after_discount', 12, 2);
            $table->timestamps();

            $table->foreign('publication_id')->references('id')->on('publications')->onDelete('cascade');
            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
        });
        Schema::create('book_return_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('book_return_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('qty');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('discount_percentage', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->nullable();
            $table->decimal('total', 12, 2);
            $table->decimal('total_after_discount', 12, 2);
            $table->timestamps();

            $table->foreign('book_return_id')->references('id')->on('book_returns')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });

        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('publication_id');
            $table->unsignedBigInteger('fiscal_year_id');
            $table->date('paid_date_ad');
            $table->string('paid_date_bs');
            $table->enum('payment_method', ['cash', 'online', 'cheque']);
            $table->decimal('amount', 12, 2);
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('publication_id')->references('id')->on('publications')->onDelete('cascade');
            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
        });
        Schema::create('book_sales', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('class_id');
            $table->date('sales_date_ad');
            $table->string('sales_date_bs');
            $table->string('bill_no')->nullable();
            $table->decimal('grand_total', 12, 2);
            $table->decimal('grand_total_after_discount', 12, 2);
            $table->decimal('discount_percentage', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->nullable();
            $table->decimal('cash_paid_amount', 12, 2)->nullable();
            $table->decimal('online_paid_amount', 12, 2)->nullable();
            $table->decimal('credit_amount', 12, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
        Schema::create('book_sale_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('book_sale_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('qty');
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->timestamps();

            $table->foreign('book_sale_id')->references('id')->on('book_sales')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
        Schema::create('sale_returns', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('fiscal_year_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('class_id');
            $table->date('return_date_ad');
            $table->string('return_date_bs');
            $table->string('bill_no')->nullable();
            $table->decimal('grand_total', 12, 2);
            $table->decimal('grand_total_after_discount', 12, 2);
            $table->decimal('discount_percentage', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('fiscal_year_id')->references('id')->on('fiscal_years')->onDelete('cascade');
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
        Schema::create('sale_return_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sale_return_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('qty');
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->timestamps();

            $table->foreign('sale_return_id')->references('id')->on('sale_returns')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_return_details');
        Schema::dropIfExists('sale_returns');
        Schema::dropIfExists('book_sale_details');
        Schema::dropIfExists('book_sales');
        Schema::dropIfExists('payment_histories');
        Schema::dropIfExists('book_return_details');
        Schema::dropIfExists('book_returns');
        Schema::dropIfExists('book_receive_details');
        Schema::dropIfExists('book_receives');
        Schema::dropIfExists('book_request_details');
        Schema::dropIfExists('book_requests');
        Schema::dropIfExists('school_class_subjects_publication');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('schools');
        Schema::dropIfExists('fiscal_years');
        Schema::dropIfExists('settings');
    }
};
