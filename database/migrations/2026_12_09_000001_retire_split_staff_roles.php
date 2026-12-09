<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Do not silently grant former limited accounts the combined authority.
        // Retain user IDs and all case/audit history; provision Satgas accounts separately.
        DB::table('users')->whereIn('role', ['chair', 'officer', 'admin'])
            ->update(['is_active'=>false, 'updated_at'=>now()]);
    }

    public function down(): void
    {
        // Intentionally do not reactivate retired accounts on rollback.
    }
};
