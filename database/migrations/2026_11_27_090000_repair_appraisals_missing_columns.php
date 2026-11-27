<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Production's migrations table had these columns' migrations marked as run
 * (hand-inserted rows in batch 99) without the columns ever being created,
 * so creating an appraisal failed with "Unknown column 'current_stage'".
 *
 * Every step checks first, so this is a no-op on databases that already
 * have the columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        $addedStage = !Schema::hasColumn('appraisals', 'current_stage');

        Schema::table('appraisals', function (Blueprint $table) use ($addedStage) {
            if ($addedStage) {
                $table->enum('current_stage', ['Staff', 'Head of Division', 'HR', 'Executive Secretary', 'Completed'])
                    ->default('Staff')
                    ->after('appraiser_id');
            }
            if (!Schema::hasColumn('appraisals', 'reminder_sent')) {
                $table->boolean('reminder_sent')->default(false)->after('appraiser_id');
            }
            if (!Schema::hasColumn('appraisals', 'last_reminder_sent')) {
                $table->timestamp('last_reminder_sent')->nullable()->after('appraiser_id');
            }
            if (!Schema::hasColumn('appraisals', 'approval_status')) {
                $table->string('approval_status')->nullable()->after('appraiser_id');
            }
            if (!Schema::hasColumn('appraisals', 'qualifications')) {
                $table->json('qualifications')->nullable()->after('contract_id');
            }
        });

        // Existing appraisals predate the stage column and would all default to
        // 'Staff'. Place each one from its recorded approvals instead.
        if ($addedStage) {
            DB::table('appraisals')->orderBy('appraisal_id')->each(function ($appraisal) {
                [$stage, $status] = $this->stageFor($appraisal);

                DB::table('appraisals')
                    ->where('appraisal_id', $appraisal->appraisal_id)
                    ->update(['current_stage' => $stage, 'approval_status' => $status]);
            });
        }
    }

    private function stageFor(object $appraisal): array
    {
        $approvals = json_decode($appraisal->appraisal_request_status ?? '', true) ?: [];

        if (($approvals['Executive Secretary'] ?? null) === 'approved') {
            return ['Completed', 'approved'];
        }
        if ($appraisal->is_draft || empty($approvals) || in_array('rejected', $approvals, true)) {
            return ['Staff', null];
        }
        if (($approvals['HR'] ?? null) === 'approved') {
            return ['Executive Secretary', null];
        }
        if (($approvals['Head of Division'] ?? null) === 'approved') {
            return ['HR', null];
        }

        return ['Head of Division', null];
    }

    public function down(): void
    {
        // Repair only: the columns belong to the original migrations.
    }
};
