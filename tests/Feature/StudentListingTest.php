<?php

namespace Tests\Feature;

use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class StudentListingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
        DB::purge('sqlite');
        Schema::create('students', function (Blueprint $table) {
            $table->string('id')->primary();
            foreach (['name', 'nis', 'nisn', 'gender', 'birth_place', 'dormitory', 'room', 'education_level', 'status', 'class_group', 'father_phone'] as $column) {
                $table->string($column)->nullable();
            }
            $table->date('birth_date')->nullable();
            $table->timestamps();
        });
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active');
        });
        for ($i = 1; $i <= 31; $i++) {
            Student::create(['name' => sprintf('Santri %02d', $i), 'nis' => (string) $i,
                'nisn' => sprintf('%010d', $i), 'gender' => 'L', 'status' => $i === 31 ? 'graduated' : 'active',
                'birth_place' => 'Banda Aceh', 'birth_date' => '2010-01-01', 'father_phone' => 'private']);
        }
    }

    private function listing(array $parameters = [])
    {
        $request = Request::create('/students', 'GET', $parameters);
        $this->app->instance('request', $request);
        return (new StudentController)->index($request)->getData()['students'];
    }

    public function test_listing_is_bounded_and_only_selects_display_fields(): void
    {
        $students = $this->listing();
        $this->assertCount(10, $students);
        $this->assertSame(30, $students->total());
        $this->assertArrayNotHasKey('father_phone', $students->first()->getAttributes());
        $page = $this->listing(['page' => 2]);
        $this->assertSame('Santri 11', $page->first()->name);
    }

    public function test_search_and_sort_run_across_all_pages(): void
    {
        $students = $this->listing(['search' => 'Santri 29']);
        $this->assertSame(1, $students->total());
        $this->assertSame('Santri 29', $students->first()->name);
        $this->assertSame(0, $this->listing(['search' => 'Santri 31'])->total());
        $this->assertSame('Santri 30', $this->listing(['direction' => 'desc'])->first()->name);
    }

    public function test_unbounded_page_size_is_rejected(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $this->listing(['per_page' => -1]);
    }

    public function test_nisn_check_includes_inactive_students_and_preserves_leading_zeroes(): void
    {
        $controller = new StudentController;
        $response = $controller->checkNisn(Request::create('/students/check-nisn', 'GET', ['nisn' => '0000000031']));
        $this->assertTrue($response->getData()->exists);
        $response = $controller->checkNisn(Request::create('/students/check-nisn', 'GET', ['nisn' => 'unknown']));
        $this->assertFalse($response->getData()->exists);
    }

    public function test_print_contains_all_matching_rows_and_escapes_content(): void
    {
        Student::where('nis', '1')->update(['name' => '<script>alert(1)</script>']);
        $request = Request::create('/students/print', 'GET');
        $this->app->instance('request', $request);
        $html = (new StudentController)->printList($request)->render();
        $this->assertStringContainsString('Santri 30', $html);
        $this->assertStringNotContainsString('Santri 31', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $request = Request::create('/students/print', 'GET', ['search' => 'Santri 29']);
        $this->app->instance('request', $request);
        $html = (new StudentController)->printList($request)->render();
        $this->assertStringContainsString('Santri 29', $html);
        $this->assertStringNotContainsString('Santri 30', $html);
    }

    public function test_listing_template_renders_only_the_current_page(): void
    {
        $students = $this->listing();
        $source = file_get_contents(resource_path('views/students/index.blade.php'));
        $source = str_replace("@extends('layouts.app')", '', $source);
        $html = \Illuminate\Support\Facades\Blade::render($source . " @yield('content') @stack('scripts')", compact('students'));
        $this->assertSame(10, substr_count($html, '<tr data-card='));
        $this->assertStringContainsString('Santri 10', $html);
        $this->assertStringNotContainsString('Santri 11', $html);
        $this->assertStringContainsString(json_encode(route('students.check-nisn')), $html);
        $this->assertStringNotContainsString('cdn.datatables.net', $html);
    }

    public function test_active_year_query_is_shared_by_partials(): void
    {
        DB::enableQueryLog();
        foreach (['students.index', 'layouts.app', 'layouts.head-css'] as $name) {
            View::callComposer(View::make($name));
        }
        $queries = collect(DB::getQueryLog());
        $this->assertCount(1, $queries->filter(fn ($query) => str_contains($query['query'], 'academic_years')));
        $this->assertCount(0, $queries->filter(fn ($query) => str_contains($query['query'], 'academic_calendars')));
    }
}
