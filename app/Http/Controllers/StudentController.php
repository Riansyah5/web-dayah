<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\RoomHistory;
use Illuminate\Http\Request;
use App\Imports\StudentImport;
use App\Exports\StudentsExport;
use App\Exports\StudentTemplateExport;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar santri.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:200',
            'per_page' => 'nullable|integer|in:10,25,50,100',
            'sort' => 'nullable|in:name,nisn,birth_place,dormitory,education_level,class_group',
            'direction' => 'nullable|in:asc,desc',
        ]);
        $students = $this->listingQuery($request)
            ->paginate((int) $request->input('per_page', 10))->withQueryString();

        return view('students.index', compact('students'));
    }

    private function listingQuery(Request $request)
    {
        $query = Student::active()->select([
            'id', 'name', 'nis', 'nisn', 'gender', 'birth_place', 'birth_date',
            'dormitory', 'room', 'education_level', 'class_group',
        ]);
        $search = trim((string) $request->input('search', ''));
        foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) as $term) {
            $query->where(function ($q) use ($term) {
                foreach (['name', 'nis', 'nisn', 'birth_place', 'birth_date', 'dormitory', 'room', 'education_level', 'class_group'] as $column) {
                    $q->orWhere($column, 'like', '%' . $term . '%');
                }
                if (mb_stripos('Laki-laki', $term) !== false) {
                    $q->orWhere('gender', 'L');
                }
                if (mb_stripos('Perempuan', $term) !== false) {
                    $q->orWhere('gender', 'P');
                }
                if (mb_stripos('Non-Mukim', $term) !== false) {
                    $q->orWhereNull('dormitory');
                }
            });
        }
        $sort = $request->input('sort', 'name');
        if (!in_array($sort, ['name', 'nisn', 'birth_place', 'dormitory', 'education_level', 'class_group'], true)) {
            $sort = 'name';
        }
        return $query->orderBy($sort, $request->input('direction') === 'desc' ? 'desc' : 'asc')->orderBy('id');
    }

    public function checkNisn(Request $request)
    {
        $data = $request->validate(['nisn' => 'required|string|max:255']);
        return response()->json(['exists' => Student::where('nisn', $data['nisn'])->exists()]);
    }

    public function printList(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:200']);
        return view('students.print', ['students' => $this->listingQuery($request)->cursor()]);
    }

    /**
     * Menampilkan form tambah santri.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Menyimpan data santri baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // --- Main Biodata ---
            'nis' => 'required|string|unique:students,nis|max:255',
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'child_order' => 'nullable|integer',

            // --- Address ---
            'nik' => 'nullable|string|size:16', // Biasanya NIK 16 digit
            'family_card_number' => 'nullable|string|size:16',
            'village' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',

            // --- Father ---
            'father_status' => 'nullable|in:alive,deceased',
            'father_name' => 'nullable|string|max:255',
            'father_nik' => 'nullable|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'father_occupation_detail' => 'nullable|string|max:255',
            'father_education' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:20',

            // --- Mother ---
            'mother_status' => 'nullable|in:alive,deceased',
            'mother_name' => 'nullable|string|max:255',
            'mother_nik' => 'nullable|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'mother_occupation_detail' => 'nullable|string|max:255',
            'mother_education' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|max:20',

            // --- Guardian ---
            'guardian_name' => 'nullable|string|max:255',
            'guardian_occupation' => 'nullable|string|max:255',
            'guardian_occupation_detail' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',

            // --- Academic ---
            'education_level' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'class_group' => 'nullable|string|max:255',
            'previous_school' => 'nullable|string|max:255',
            'acceptance_date' => 'nullable|date',
            'accepted_in_grade' => 'nullable|string|max:255',
            'status' => 'required|in:active,graduated,moved,suspended',

            // --- Boarding ---
            'dormitory' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        // Logika Mengubah 08 menjadi 62
        foreach (['father_phone', 'mother_phone', 'guardian_phone'] as $field) {
            if (!empty($validatedData[$field])) {
                // 1. Hapus karakter non-angka (spasi, strip, dll)
                $phone = preg_replace('/[^0-9]/', '', $validatedData[$field]);

                // 2. Cek jika diawali '0', ganti dengan '62'
                if (strpos($phone, '0') === 0) {
                    $phone = '62' . substr($phone, 1);
                }

                $validatedData[$field] = $phone;
            }
        }

        Student::create($validatedData);

        return redirect()->route('students.index')->with('success', 'Data Santri berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail santri.
     */
    public function show(Student $student)
    {

        $all_rooms = \App\Models\Room::with('dorm')->withCount('assignments')->get();

        // Load relasi classrooms beserta tahun ajaran, tingkat, dan jenjang
        $student->load(['classrooms.academicYear', 'classrooms.level.stage', 'classrooms.major']);

        // Sort manual collection classrooms berdasarkan nama tahun ajaran (descending)
        $sortedClassrooms = $student->classrooms->sortByDesc(function ($classroom) {
            return $classroom->academicYear->name . ' ' . $classroom->academicYear->semester;
        });
        $student->setRelation('classrooms', $sortedClassrooms);

        return view('students.show', compact('student', 'all_rooms'));
    }

    /**
     * Menampilkan form edit santri.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Mengupdate data santri.
     */
    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            // --- Validasi NIS (Ignore ID saat ini agar tidak error "sudah ada") ---
            'nis' => ['required', 'string', 'max:255', Rule::unique('students')->ignore($student->id)],
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'child_order' => 'nullable|integer',

            // --- Address ---
            'nik' => 'nullable|string|max:16',
            'family_card_number' => 'nullable|string|max:16',
            'village' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',

            // --- Father ---
            'father_status' => 'required|in:alive,deceased',
            'father_name' => 'nullable|string|max:255',
            'father_nik' => 'nullable|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'father_occupation_detail' => 'nullable|string|max:255',
            'father_education' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:20',

            // --- Mother ---
            'mother_status' => 'required|in:alive,deceased',
            'mother_name' => 'nullable|string|max:255',
            'mother_nik' => 'nullable|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'mother_occupation_detail' => 'nullable|string|max:255',
            'mother_education' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|max:20',

            // --- Guardian ---
            'guardian_name' => 'nullable|string|max:255',
            'guardian_occupation' => 'nullable|string|max:255',
            'guardian_occupation_detail' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',

            // --- Academic ---
            'education_level' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'class_group' => 'nullable|string|max:255',
            'previous_school' => 'nullable|string|max:255',
            'acceptance_date' => 'nullable|date',
            'accepted_in_grade' => 'nullable|string|max:255',
            'status' => 'required|in:active,graduated,moved,suspended',

            // --- Boarding ---
            'dormitory' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        // Logika Mengubah 08 menjadi 62
        foreach (['father_phone', 'mother_phone', 'guardian_phone'] as $field) {
            if (!empty($validatedData[$field])) {
                $phone = preg_replace('/[^0-9]/', '', $validatedData[$field]);

                if (strpos($phone, '0') === 0) {
                    $phone = '62' . substr($phone, 1);
                }

                $validatedData[$field] = $phone;
            }
        }

        $student->update($validatedData);

        return redirect()->route('students.show', $student->id)->with('success', 'Data Santri berhasil diperbarui.');
    }

    /**
     * Menghapus data santri.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data Santri berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new StudentImport, $request->file('file'));
            return redirect()->route('students.index')->with('success', 'Data santri berhasil diimpor dari Excel.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            // Bisa redirect kembali dengan pesan error spesifik jika mau
            return redirect()->back()->with('error', 'Gagal Impor. Cek baris: ' . $failures[0]->row() . '. Error: ' . $failures[0]->errors()[0]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan format Excel. Pastikan gunakan Template.');
        }
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'xlsx');
        $extension = $format === 'csv' ? 'csv' : 'xlsx';
        $writerType = $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return Excel::download(new StudentsExport, 'data_santri_full.' . $extension, $writerType);
    }

    public function downloadTemplate()
    {
        return Excel::download(new StudentTemplateExport, 'template_import_santri.xlsx');
    }
    // ----------------------------------------------------------------------
    // fitur kamar dan pindah kamar santri
    public function rooms()
    {
        // Ambil data santri aktif yang memiliki asrama dan kamar
        $dormitories = \App\Models\Student::where('status', 'active')
            ->whereNotNull('dormitory')
            ->whereNotNull('room')
            ->where('dormitory', '!=', '') // Pastikan tidak string kosong
            ->orderBy('dormitory')
            ->orderBy('room') // Urutkan nomor kamar
            ->get()
            ->groupBy(['dormitory', 'room']);
        // Hasil grouping: ['Asrama A' => ['Kamar 1' => [Student1, Student2], 'Kamar 2' => ...]]

        // Ambil data detail kamar untuk info warden
        $allRooms = \App\Models\Room::with(['dorm', 'warden'])->get();
        $roomDetails = [];
        foreach ($allRooms as $r) {
            if ($r->dorm) {
                $roomDetails[$r->dorm->name][$r->name] = $r;
            }
        }

        return view('students.rooms', compact('dormitories', 'roomDetails'));
    }

    public function moveRoom(Request $request, Student $student)
    {
        $request->validate([
            'new_room_id' => 'required|exists:rooms,id',
            'move_date'   => 'required|date',
            'reason'      => 'required|string'
        ]);

        // Cari assignment aktif untuk santri ini
        // Kita gunakan relasi currentRoomAssignment yang ada di model Student
        $assignment = $student->currentRoomAssignment;

        if (!$assignment) {
            return back()->with('error', 'Santri belum memiliki penempatan kamar aktif. Silakan lakukan penempatan awal.');
        }

        // Cek apakah kamar baru sama dengan kamar lama
        if ($assignment->room_id == $request->new_room_id) {
            return back()->with('error', 'Santri sudah berada di kamar tersebut.');
        }

        // Set properti sementara agar bisa dibaca oleh Model Event (RoomAssignment)
        $assignment->move_reason = $request->reason;
        $assignment->move_date = $request->move_date;

        // Update room_id (Ini akan memicu event 'updated' di model RoomAssignment)
        $assignment->update(['room_id' => $request->new_room_id]);

        return back()->with('success', 'Santri berhasil dipindahkan.');
    }
}
