<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 15);
            $table->string('state', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->timestamps();
        });


        Schema::create('application_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name');
            $table->string('operation');
            $table->unsignedBigInteger('record_id');
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->timestamp('changed_at')->useCurrent();
        });


        DB::unprepared('
        CREATE OR REPLACE FUNCTION audit_trigger_function()
        RETURNS TRIGGER AS $$
        BEGIN

        IF TG_OP = \'INSERT\' THEN
            INSERT INTO application_logs(table_name,operation,record_id,new_data)
            VALUES (TG_TABLE_NAME,\'INSERT\',NEW.id,row_to_json(NEW));
            RETURN NEW;

        ELSIF TG_OP = \'UPDATE\' THEN
            INSERT INTO application_logs(table_name,operation,record_id,old_data,new_data)
            VALUES (TG_TABLE_NAME,\'UPDATE\',NEW.id,row_to_json(OLD),row_to_json(NEW));
            RETURN NEW;

        ELSIF TG_OP = \'DELETE\' THEN
            INSERT INTO application_logs(table_name,operation,record_id,old_data)
            VALUES (TG_TABLE_NAME,\'DELETE\',OLD.id,row_to_json(OLD));
            RETURN OLD;

        END IF;

        END;
        $$ LANGUAGE plpgsql;
        ');


        DB::unprepared('
        CREATE TRIGGER applicants_audit_trigger
        AFTER INSERT OR UPDATE OR DELETE
        ON applicants
        FOR EACH ROW
        EXECUTE FUNCTION audit_trigger_function();
        ');
    }

    public function down(): void
    {

        DB::unprepared("DROP TRIGGER IF EXISTS applicants_audit_trigger ON applicants");

        DB::unprepared("DROP FUNCTION IF EXISTS audit_trigger_function");

        Schema::dropIfExists('applicants');

        Schema::dropIfExists('application_logs');
    }
};