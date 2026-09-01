<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Admission::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_full_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $admissions = $query->latest()->paginate(15)->withQueryString();

        $statusCounts = [
            'total' => Admission::count(),
            'pendiente' => Admission::where('status', 'pendiente')->count(),
            'en_revision' => Admission::where('status', 'en_revision')->count(),
            'contactado' => Admission::where('status', 'contactado')->count(),
            'aprobado' => Admission::where('status', 'aprobado')->count(),
            'rechazado' => Admission::where('status', 'rechazado')->count(),
        ];

        return view('admin.admissions.index', compact('admissions', 'statusCounts'));
    }

    public function show(Admission $admission)
    {
        return view('admin.admissions.show', compact('admission'));
    }

    public function updateStatus(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pendiente,en_revision,contactado,aprobado,rechazado'],
            'notes' => ['nullable', 'string'],
        ]);

        $oldStatus = $admission->status;
        $admission->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'status_changed',
            'module' => 'admissions',
            'description' => "Estado de solicitud #{$admission->id} ({$admission->student_full_name}) cambiado de '{$oldStatus}' a '{$admission->status}'.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'El estado de la postulación ha sido actualizado con éxito.');
    }

    public function destroy(Request $request, Admission $admission)
    {
        $name = $admission->student_full_name;
        $admission->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'admissions',
            'description' => "Solicitud de admisión para {$name} eliminada.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.admissions.index')
            ->with('success', 'Solicitud de admisión eliminada.');
    }
}