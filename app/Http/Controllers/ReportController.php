<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * <<extend>> of View Progress Tracking (FR #7): Teachers only.
     * Fetch IEP + progress data for selected student -> Generate report preview.
     */
    public function preview(Student $student)
    {
        $student->load(['ieps.progressTrackings', 'schoolClass']);
        return view('reports.preview', compact('student'));
    }


    public function exportPdf(Student $student)
    {
        $student->load(['ieps.progressTrackings', 'schoolClass']);

        $pdf = \PDF::loadView('reports.pdf', compact('student'));

        return $pdf->download('IEP_Report_' . $student->student_name . '.pdf');
    }
}
