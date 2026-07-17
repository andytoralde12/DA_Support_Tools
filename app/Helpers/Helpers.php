<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (!function_exists('activity')) {
    function log_audit($action, $table, $originalRecordId = null, $recordId = null, $old = null, $new = null)
    {
        DB::table('activity_logs')->insert([
            'user_id'            => Auth::user()->email ?? Auth::id(),
            'action'             => $action,
            'table_name'         => $table,
            'original_record_id' => $originalRecordId,
            'record_id'          => $recordId,
            'old_values'         => $old ? json_encode($old) : null,
            'new_values'         => $new ? json_encode($new) : null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
    }
}