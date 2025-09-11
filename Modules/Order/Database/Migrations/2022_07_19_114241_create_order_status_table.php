<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Order\Entities\OrderStatus;

class CreateOrderStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->timestamps();
        });

        $OrderStatus = [
            ['en' => 'Order Sent To Branch', 'ar' => 'تم ارسال الطلب للفرع'],
            ['en' => 'Accepted And Preparing', 'ar' => 'مقبول وجاري التحضير'],
            ['en' => 'Order Ready', 'ar' => 'الطلب جاهز للتسليم'],
            ['en' => 'On The Way', 'ar' => 'جاري التوصيل للعميل'],
            ['en' => 'Done', 'ar' => 'تم التوصيل بنجاح'],
            ['en' => 'Fail', 'ar' => 'فشل في توصيل الطلب للعميل'],
            ['en' => 'Cancelled', 'ar' => 'تم الغاء الطلب'],
        ];

        foreach ($OrderStatus as $data) {
            OrderStatus::create(['title' => $data]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_status');
    }
}
