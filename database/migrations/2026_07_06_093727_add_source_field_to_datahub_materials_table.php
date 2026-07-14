<?php

use Dpb\VirtualComponents\Enums\DataSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TableName = 'datahub_materials';
    private const SourceFieldName = 'source';
    private const SerialNumberFieldName = 'serial_number';
    private const ZeusIndexFieldName = 'zeus_sn_index';
    private const ZeusIndexName = 'unique_zeus_serial_number';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if(Schema::hasTable(self::TableName)) {
            Schema::table(self::TableName, function (Blueprint $table) {
                if(!Schema::hasColumn(self::TableName, self::SourceFieldName)) {
                    $table->enum(self::SourceFieldName, DataSource::allValues())->default('datahub');
                }
                if(!Schema::hasColumn(self::TableName, self::SerialNumberFieldName)) {
                    $table->string(self::SerialNumberFieldName)->nullable();
                }

                if(!Schema::hasColumn(self::TableName, self::ZeusIndexFieldName)) {
                    $table->string(self::ZeusIndexFieldName, 255)
                          ->virtualAs("IF(source = 'zeus', serial_number, NULL)");
                }
                
                $table->unique(self::ZeusIndexFieldName, self::ZeusIndexName);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable(self::TableName)) {
            Schema::table(self::TableName, function (Blueprint $table) {

                if (Schema::hasColumn(self::TableName, self::ZeusIndexFieldName)) {
                    $table->dropUnique(self::ZeusIndexName);
                    $table->dropColumn(self::ZeusIndexFieldName);
                }
                
                if (Schema::hasColumn(self::TableName, self::SourceFieldName)) {
                    $table->dropColumn(self::SourceFieldName);
                }
                if (Schema::hasColumn(self::TableName, self::SerialNumberFieldName)) {
                    $table->dropColumn(self::SerialNumberFieldName);
                }
            });
        }
    }
};