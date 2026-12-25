<?php

use App\Models\Category;
use App\Models\Motorcycle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //add a url_name column
        Schema::table('categories', function (Blueprint $table) {
            $table->string('url_name')->nullable()->unique()->after('name');
        });

        Schema::table('motorcycles', function (Blueprint $table) {
            $table->string('url_name')->nullable()->unique()->after('name');
        });

        //save every row again, so the model fills in its url_name
        foreach (Category::all() as $category) {
            $category->save();
        }

        foreach (Motorcycle::all() as $motorcycle) {
            $motorcycle->save();
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['url_name']);
            $table->dropColumn('url_name');
        });

        Schema::table('motorcycles', function (Blueprint $table) {
            $table->dropUnique(['url_name']);
            $table->dropColumn('url_name');
        });
    }
};