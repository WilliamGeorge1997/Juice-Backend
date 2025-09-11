<?php

use Modules\Branch\Entities\Branch;
use Modules\Product\Entities\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Product\Entities\ProductAttribute;


class CreateBranchProductAttributeValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('branch_product_attribute_values', function (Blueprint $table) {
            $table->foreignIdFor(Branch::class)->index()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Product::class)->index()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductAttribute::class)->index()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('product_attribute_value_id')->index();
            $table->unsignedDecimal('price', 10, 2);
            $table->timestamps();

            $table->foreign('product_attribute_value_id', 'branch_prod_attr_val_fk')->references('id')->on('product_attribute_values')->cascadeOnDelete();
            $table->unique(['branch_id', 'product_attribute_value_id'], 'branch_product_attribute_value_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('branch_product_attribute_values');
    }
}
