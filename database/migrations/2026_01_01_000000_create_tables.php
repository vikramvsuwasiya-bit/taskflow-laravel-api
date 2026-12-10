<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
 Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('role')->default('USER');$t->rememberToken();$t->timestamps();});
 Schema::create('projects',function(Blueprint $t){$t->id();$t->string('name');$t->text('description')->nullable();$t->timestamps();});
 Schema::create('tasks',function(Blueprint $t){$t->id();$t->foreignId('project_id')->constrained()->cascadeOnDelete();$t->foreignId('assigned_user_id')->constrained('users');$t->string('title');$t->text('description')->nullable();$t->string('status')->default('TODO');$t->string('priority');$t->date('due_date');$t->timestamps();$t->index(['status','due_date']);});
 Schema::create('personal_access_tokens',function(Blueprint $t){$t->id();$t->morphs('tokenable');$t->text('name');$t->string('token',64)->unique();$t->text('abilities')->nullable();$t->timestamp('last_used_at')->nullable();$t->timestamp('expires_at')->nullable();$t->timestamps();});
 }
 public function down(): void {foreach(['personal_access_tokens','tasks','projects','users'] as $table) Schema::dropIfExists($table);}
};