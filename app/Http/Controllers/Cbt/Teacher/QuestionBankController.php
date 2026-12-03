<?php

namespace App\Http\Controllers\Cbt\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CbtExam;
use App\Models\CbtOption;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Level;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QuestionBankController extends Controller
{
    /**
     * Pastikan guru hanya mengakses bank soal miliknya (Admin/Superadmin bebas).
     */
    private function authorizeBank(CbtQuestionBank $bank): void
    {
        $user = Auth::user();
        if (in_array($user->role, ['Admin', 'Superadmin'])) {
            return;
        }

        $teacher = Teacher::where('name', $user->name)->first();
        if (!$teacher) {
            abort(403, 'Akun Anda tidak terhubung dengan data guru.');
        }

        if ($bank->teacher_id !== $teacher->id) {
            abort(403, 'Akses ditolak.');
        }
    }

    /**
     * Salin file media pada disk public agar salinan bank soal independen dari aslinya.
     */
    private function copyPublicFile(?string $path, string $directory): ?string
    {
        if (!$path || !Storage::disk('public')->exists($path)) {
            return null;
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $newPath = trim($directory, '/') . '/' . Str::uuid() . ($extension ? '.' . $extension : '');
        Storage::disk('public')->copy($path, $newPath);

        return $newPath;
    }
    // Menampilkan daftar bank soal milik guru yang login
    public function index()
    {
        // Mengambil data guru berdasarkan nama user yang login
        $user = Auth::user();
        $teacher = Teacher::where('name', $user->name)->first();
        
        $subjects = Subject::orderBy('name')->get();
        $levels = Level::all();

        if (!$teacher) {
            if (in_array($user->role, ['Admin', 'Superadmin'])) {
                $banks = CbtQuestionBank::withCount('questions')->latest()->get();
                return view('cbt.teacher.banks.index', compact('banks', 'subjects', 'levels'));
            }
            abort(403, 'Akun Anda tidak terhubung dengan data guru.');
        }

        $banks = CbtQuestionBank::where('teacher_id', $teacher->id)
                    ->withCount('questions')
                    ->latest()
                    ->get();

        return view('cbt.teacher.banks.index', compact('banks', 'subjects', 'levels'));
    }

    // Menyimpan bank soal baru
    public function store(Request $request)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'level' => 'required|string|max:50',
        ]);

        $user = Auth::user();
        $teacher = Teacher::where('name', $user->name)->first();

        if (!$teacher) {
            if (in_array($user->role, ['Admin', 'Superadmin'])) {
                return back()->with('error', 'Admin harus terhubung dengan data guru untuk membuat bank soal.');
            }
            abort(403, 'Akun Anda tidak terhubung dengan data guru.');
        }

        CbtQuestionBank::create([
            'teacher_id' => $teacher->id,
            'subject_name' => $request->subject_name,
            'level' => $request->level,
            // Generate kode unik, misal: NHW-8A2F
            'bank_code' => strtoupper(substr($request->subject_name, 0, 3)) . '-' . strtoupper(Str::random(4)),
            'is_active' => true,
        ]);

        return back()->with('success', 'Bank Soal berhasil dibuat.');
    }

    // Melihat isi soal di dalam bank soal
    public function show(CbtQuestionBank $bank)
    {
        $this->authorizeBank($bank);

        $bank->load('questions.options');
        $examsCount = $bank->exams()->count();
        $isUsedInExam = $examsCount > 0;

        return view('cbt.teacher.banks.show', compact('bank', 'isUsedInExam', 'examsCount'));
    }

    // Duplikat / Salin Bank Soal beserta seluruh soal, opsi, dan media
    public function duplicate(CbtQuestionBank $bank)
    {
        $this->authorizeBank($bank);

        $newBank = DB::transaction(function () use ($bank) {
            $bank->load('questions.options');

            $newSubjectName = $bank->subject_name . ' (Salinan)';
            $newBank = CbtQuestionBank::create([
                'teacher_id' => $bank->teacher_id,
                'subject_name' => $newSubjectName,
                'level' => $bank->level,
                'bank_code' => strtoupper(substr($bank->subject_name, 0, 3)) . '-' . strtoupper(Str::random(4)),
                'is_active' => false, // Draft dulu agar siap diedit sebelum dipilih Admin
            ]);

            foreach ($bank->questions as $question) {
                $newQuestion = CbtQuestion::create([
                    'cbt_question_bank_id' => $newBank->id,
                    'type' => $question->type,
                    'question_text' => $question->question_text,
                    'score_weight' => $question->score_weight,
                    'image_file' => $this->copyPublicFile($question->image_file, 'cbt/questions/images'),
                    'audio_file' => $this->copyPublicFile($question->audio_file, 'cbt/questions/audio'),
                ]);

                foreach ($question->options as $option) {
                    CbtOption::create([
                        'cbt_question_id' => $newQuestion->id,
                        'option_text' => $option->option_text,
                        'image_file' => $this->copyPublicFile($option->image_file, 'cbt/options/images'),
                        'is_correct' => $option->is_correct,
                    ]);
                }
            }

            return $newBank;
        });

        return redirect()->route('teacher.cbt.banks.show', $newBank->id)
            ->with('success', 'Bank Soal berhasil diduplikat sebagai Draft baru. Anda bebas mengedit tanpa memengaruhi riwayat ujian lama.');
    }

    // Hapus Bank Soal (Safe Delete)
    public function destroy(CbtQuestionBank $bank)
    {
        $this->authorizeBank($bank);

        // Cek apakah bank soal ini sudah pernah di-generate menjadi Jadwal Ujian
        if ($bank->exams()->exists()) {
            return back()->with('error', 'GAGAL MENGHAPUS: Bank Soal ini sudah digunakan dalam pelaksanaan ujian. Jika sudah tidak terpakai, silakan ubah statusnya menjadi Draft (Tidak Aktif).');
        }

        // Jika belum pernah dipakai, aman untuk dihapus
        $bank->delete();

        return redirect()->route('teacher.cbt.banks.index')->with('success', 'Bank Soal beserta seluruh isinya berhasil dihapus permanen.');
    }

    // [BARU] Ubah Status Bank Soal (Aktif / Draft)
    public function toggleStatus(CbtQuestionBank $bank)
    {
        $this->authorizeBank($bank);

        // Ubah status kebalikannya (True jadi False, False jadi True)
        $bank->update([
            'is_active' => !$bank->is_active
        ]);

        $statusMessage = $bank->is_active 
            ? 'Bank Soal diaktifkan dan sekarang BISA dipilih oleh Admin untuk jadwal ujian.' 
            : 'Bank Soal diubah menjadi Draft dan TIDAK AKAN MUNCUL di pilihan Admin.';

        return back()->with('success', $statusMessage);
    }
}