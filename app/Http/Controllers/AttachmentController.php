<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Attachment::with('uploader')->orderByDesc('created_at')->orderByDesc('id');

        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        $attachments = $query->paginate(20)->withQueryString();
        $entityTypes = ['project', 'task', 'work_order', 'qc_inspection', 'issue'];

        return view('attachments.index', compact('attachments', 'entityTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'entity_type' => ['required', 'in:project,task,work_order,qc_inspection,issue'],
            'entity_id' => ['required', 'integer', 'min:1'],
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip'],
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments/' . $data['entity_type'], 'public');

        $attachment = Attachment::create([
            'entity_type' => $data['entity_type'],
            'entity_id' => $data['entity_id'],
            'uploaded_by' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_url' => Storage::url($path),
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize(),
            'created_at' => now(),
        ]);

        AuditLogger::log('upload', 'attachment', $attachment->id, null, [
            'entity_type' => $attachment->entity_type,
            'entity_id' => $attachment->entity_id,
            'file_name' => $attachment->file_name,
        ]);

        return back()->with('success', 'Lampiran berhasil diunggah.');
    }

    public function destroy(Attachment $attachment)
    {
        $role = auth()->user()->role->name ?? '';
        abort_if($role !== 'Admin' && $attachment->uploaded_by !== auth()->id(), 403);

        $relativePath = ltrim(str_replace('/storage/', '', $attachment->file_url), '/');
        if ($relativePath && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }

        $old = [
            'entity_type' => $attachment->entity_type,
            'entity_id' => $attachment->entity_id,
            'file_name' => $attachment->file_name,
        ];
        $id = $attachment->id;
        $attachment->delete();

        AuditLogger::log('delete', 'attachment', $id, $old, null);

        return back()->with('success', 'Lampiran dihapus.');
    }
}