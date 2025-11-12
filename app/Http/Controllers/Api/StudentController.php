<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StudentController extends Controller
{
    public function index()
    {
        return Student::orderByDesc('id')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:20|unique:students,nim',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'sometimes|email|max:100',
            'no_hp' => 'sometimes|string|max:20',
            'jurusan' => 'sometimes|string|max:100',
            'semester' => 'sometimes|in:1,2,3,4,5,6,7,8',
            'ipk' => 'sometimes|numeric|min:0|max:4',
            'status' => 'sometimes|in:aktif,cuti,lulus,dropout',
        ]);

        $student = Student::create($data);
        return response()->json($student, Response::HTTP_CREATED);
    }

    public function show(Student $student)
    {
        return $student;
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'nim' => 'sometimes|string|max:20|unique:students,nim,' . $student->id,
            'nama_lengkap' => 'sometimes|string|max:150',
            'email' => 'sometimes|email|max:100',
            'no_hp' => 'sometimes|string|max:20',
            'jurusan' => 'sometimes|string|max:100',
            'semester' => 'sometimes|in:1,2,3,4,5,6,7,8',
            'ipk' => 'sometimes|numeric|min:0|max:4',
            'status' => 'sometimes|in:aktif,cuti,lulus,dropout',
        ]);

        $student->update($data);
        return $student;
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent();
    }
}
