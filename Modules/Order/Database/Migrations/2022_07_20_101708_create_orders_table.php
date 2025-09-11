<?php

use Modules\Branch\Entities\Branch;
use Illuminate\Support\Facades\Schema;
use Modules\Order\Entities\OrderMethod;
use Modules\Order\Entities\OrderStatus;
use Illuminate\Database\Schema\Blueprint;
use Modules\Order\Entities\PaymentMethod;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->text('track_id')->nullable();
            $table->unsignedFloat('subtotal')->default(0);
            $table->unsignedFloat('discount')->default(0);
            $table->tinyInteger('discount_type')->index()->nullable();
            $table->unsignedFloat('tax')->default(0);
            $table->unsignedFloat('delivery_fee')->default(0);
            $table->unsignedFloat('total')->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->string('notes')->nullable();
            $table->foreignIdFor(Branch::class)->index()->nullable()->constrained()->restrictOnDelete();
            $table->foreignIdFor(OrderMethod::class)->index()->nullable()->constrained()->restrictOnDelete();
            $table->foreignIdFor(PaymentMethod::class)->index()->nullable()->constrained()->restrictOnDelete();
            $table->foreignIdFor(OrderStatus::class)->index()->nullable()->constrained()->restrictOnDelete();
            $table->integer('duration_time')->default(20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
