<?php

namespace Tests\Feature;

use App\Http\Controllers\Cbt\Admin\CbtMonitorController;
use App\Http\Controllers\Cbt\Student\ExamEngineController;
use App\Models\CbtAccount;
use App\Models\CbtExam;
use App\Models\CbtStudentExam;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CbtReopenExamTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
        DB::purge('sqlite');
        Schema::create('cbt_exams', function (Blueprint $table) {
            $table->id();
            $table->integer('duration');
            $table->dateTime('end_time');
            $table->boolean('is_paused')->default(false);
            $table->timestamps();
        });
        Schema::create('cbt_student_exams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cbt_exam_id');
            $table->unsignedBigInteger('cbt_account_id');
            $table->string('status');
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->dateTime('last_active_at');
            $table->integer('extra_minutes')->default(0);
            $table->string('warning_message')->nullable();
            $table->timestamps();
        });
        Schema::create('cbt_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
        });
        Schema::create('cbt_student_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cbt_student_exam_id');
            $table->integer('question_order');
        });
        $account = new CbtAccount;
        $account->id = 1;
        $this->actingAs($account, 'cbt');
        Carbon::setTestNow('2026-12-08 12:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function attempt(string $status = 'finished', string $end = '13:00:00'): CbtStudentExam
    {
        $exam = CbtExam::create(['duration' => 60, 'end_time' => '2026-12-08 '.$end]);
        return CbtStudentExam::create([
            'cbt_exam_id' => $exam->id, 'cbt_account_id' => 1,
            'status' => $status, 'started_at' => '2026-12-08 10:50:00',
            'finished_at' => $status === 'finished' ? '2026-12-08 11:00:00' : null,
            'last_active_at' => Carbon::now(),
        ]);
    }

    public function test_expired_attempt_can_reopen_and_resume_with_thirty_minutes(): void
    {
        $attempt = $this->attempt();
        $response = (new CbtMonitorController)->reopen(
            Request::create('/', 'POST', ['extra_minutes' => 30]), $attempt->exam, $attempt->id
        );
        $this->assertSame('success', $response->getData()->status);
        $attempt->refresh();
        $this->assertSame('working', $attempt->status);
        $this->assertNull($attempt->finished_at);
        $this->assertSame('12:30:00', $attempt->deadline()->format('H:i:s'));
        $view = (new ExamEngineController)->showEngine($attempt->id, Request::create('/'));
        $this->assertSame(1800, $view->getData()['remainingSeconds']);
        $this->assertSame('working', $attempt->fresh()->status);
        $heartbeat = (new ExamEngineController)->heartbeat($attempt->id);
        $this->assertSame('alive', $heartbeat->getData()->status);
    }

    public function test_extension_can_pass_schedule_and_expires_at_new_deadline(): void
    {
        $attempt = $this->attempt('finished', '11:00:00');
        (new CbtMonitorController)->reopen(Request::create('/', 'POST', ['extra_minutes' => 30]), $attempt->exam, $attempt->id);
        $this->assertSame('alive', (new ExamEngineController)->heartbeat($attempt->id)->getData()->status);
        Carbon::setTestNow('2026-12-08 12:30:00');
        // Keep heartbeat recent, so offline compensation does not apply.
        $attempt->update(['last_active_at' => Carbon::now()->subSeconds(15)]);
        $this->assertSame('dead_or_finished', (new ExamEngineController)->heartbeat($attempt->id)->getData()->status);
    }

    public function test_normal_attempt_still_obeys_schedule(): void
    {
        $attempt = $this->attempt('working', '11:00:00');
        $this->assertSame('11:00:00', $attempt->deadline()->format('H:i:s'));
        $this->assertSame('dead_or_finished', (new ExamEngineController)->heartbeat($attempt->id)->getData()->status);
    }

    public function test_extension_preserves_remaining_time_and_compensates_partial_minutes(): void
    {
        $attempt = $this->attempt();
        $this->assertSame(30, $attempt->extraMinutesAfterExtension(30, Carbon::parse('2026-12-08 11:20:00')));
        $this->assertSame(30, $attempt->extraMinutesAfterExtension(30, Carbon::parse('2026-12-08 11:50:00')));
        $this->assertSame(41, $attempt->extraMinutesAfterExtension(30, Carbon::parse('2026-12-08 12:00:01')));
        $attempt->extra_minutes = 40;
        $this->assertSame(70, $attempt->extraMinutesAfterExtension(30, Carbon::now()));
    }
}
