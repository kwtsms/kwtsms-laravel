<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Hide verification codes in the log rows of earlier versions, as new rows do. This cannot be undone.
     */
    public function up(): void
    {
        DB::table('kwtsms_logs')
            ->whereIn('event_type', ['otp', 'cod_otp', 'password_reset'])
            ->select(['id', 'message', 'api_request'])
            ->chunkById(500, function ($rows) {
                // One transaction per 500 rows: a large log is done in seconds, not minutes.
                DB::transaction(function () use ($rows): void {
                    foreach ($rows as $row) {
                        $message = preg_replace('/\d{4,}/', '***', (string) $row->message) ?? '***';
                        $request = json_decode((string) $row->api_request, true);
                        $update = ['message' => $message];
                        if (is_array($request) && isset($request['message'])) {
                            $request['message'] = $message;
                            $update['api_request'] = json_encode($request);
                        }
                        DB::table('kwtsms_logs')->where('id', $row->id)->update($update);
                    }
                });
            });
    }

    public function down(): void
    {
        // The codes are gone on purpose.
    }
};
