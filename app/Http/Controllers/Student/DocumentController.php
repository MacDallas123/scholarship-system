<?php
// app/Http/Controllers/Student/DocumentController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Application;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    protected $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Show the documents page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $student = Auth::user()->student;
        $documents = Document::where('student_id', $student->id)
            ->with('application')
            ->latest()
            ->paginate(15);
        
        $applications = Application::where('student_id', $student->id)
            ->whereIn('status', ['pending_payment', 'processing', 'reviewed'])
            ->get();

        return view('student.documents.index', compact('documents', 'applications'));
    }

    /**
     * Upload a document.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function upload(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'type' => 'required|string|in:transcript,cv,recommendation,passport,other',
            'application_id' => 'nullable|exists:applications,id',
        ]);

        $student = Auth::user()->student;
        $file = $request->file('document');

        // Upload file
        $path = $this->fileUploadService->uploadDocument(
            $file,
            'documents/' . $student->id,
            $student->user_id
        );

        // Create document record
        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => $request->application_id,
            'name' => $request->type,
            'type' => $request->type,
            'path' => $path,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'status' => 'pending',
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    /**
     * Delete a document.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Document $document)
    {
        if ($document->student_id !== Auth::user()->student->id) {
            abort(403);
        }

        // Delete file
        $this->fileUploadService->deleteFile($document->path);
        
        // Delete record
        $document->delete();

        return back()->with('success', 'Document deleted successfully!');
    }

    /**
     * Download a document.
     *
     * @param  \App\Models\Document  $document
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download(Document $document)
    {
        if ($document->student_id !== Auth::user()->student->id) {
            abort(403);
        }

        $path = storage_path('app/public/' . $document->path);
        
        if (!file_exists($path)) {
            return back()->with('error', 'File not found.');
        }

        return response()->download($path, $document->name . '.' . pathinfo($document->path, PATHINFO_EXTENSION));
    }
}