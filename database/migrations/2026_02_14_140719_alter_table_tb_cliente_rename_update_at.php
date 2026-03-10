<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_cliente', function (Blueprint $table) {

            // Se existir foreign antiga, remove
            if (Schema::hasColumn('tb_cliente', 'id_cliente')) {
                try {
                    $table->dropForeign(['id_cliente']);
                } catch (\Exception $e) {}
                
                $table->renameColumn('id_cliente','id_admin');
            }

            // Só renomeia se realmente existir
            if (Schema::hasColumn('tb_cliente', 'update_at')) {
                $table->renameColumn('update_at','updated_at');
            }
        });

        // Cria nova foreign
        Schema::table('tb_cliente', function (Blueprint $table) {
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tb_cliente', function (Blueprint $table) {

            $table->dropForeign(['id_admin']);

            $table->renameColumn('id_admin','id_cliente');
        });
    }
};
