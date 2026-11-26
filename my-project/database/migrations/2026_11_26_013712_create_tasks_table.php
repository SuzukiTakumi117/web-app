<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // 一覧のナンバー（No.）
            $table->string('task_name'); // タスク内容（登録フォームの name="task_name" に対応）
            $table->date('due_date'); // 期限（登録フォームの name="due_date" に対応）
            $table->string('status')->default('可'); // 状態（済 / 可 / 不可）
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};