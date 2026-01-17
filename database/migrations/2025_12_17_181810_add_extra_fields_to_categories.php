<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

public function up(): void
{
Schema::table('categories', function (Blueprint $table) {

$table->string('slug')->unique()->after('name');
$table->string('image_url')->nullable()->after('slug');
$table->text('description')->nullable()->after('image_url');
$table->boolean('is_active')->default(true)->after('description');

});
}

public function down(): void
{
Schema::table('categories', function (Blueprint $table) {
$table->dropColumn([
'slug',
'image_url',
'description',
'is_active',
]);
});
}
};