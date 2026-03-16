<?php

// ============================================================
// database/migrations/create_projects_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up(): void {
Schema::create('projects', function (Blueprint $table) {
$table->id();
$table->string('title');
$table->string('location');
$table->string('category');
$table->integer('year');
$table->text('description')->nullable();
$table->enum('status',['published','draft'])->default('published');
$table->json('images')->nullable();
$table->timestamps();
});
}
public function down(): void { Schema::dropIfExists('projects'); }
};