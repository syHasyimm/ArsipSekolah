<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    /**
     * Display a listing of documents.
     */
    public function index()
    {
        $documents = Document::with(['user', 'category'])->latest()->paginate(10);
        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('documents.create', compact('categories'));
    }

    /**
     * Store a newly created document in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'file' => 'required|file|mimes:pdf|max:10240', // Max 10MB
            'description' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents', $fileName, 'public');

        Document::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'file_path' => $filePath,
            'unique_hash' => \Illuminate\Support\Str::random(16),
            'description' => $request->description,
        ]);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diupload.');
    }

    /**
     * Display the specified document.
     */
    public function show(Document $document)
    {
        // Eager load relations to prevent N+1
        $document->load(['user', 'category']);
        
        // Generate verification URL
        $verificationUrl = url('/verify/' . $document->unique_hash);

        return view('documents.show', compact('document', 'verificationUrl'));
    }

    /**
     * Show the form for editing the specified document.
     */
    public function edit(Document $document)
    {
        // Eager load category relation for current file info
        $document->load('category');
        
        $categories = \App\Models\Category::all();
        return view('documents.edit', compact('document', 'categories'));
    }

    /**
     * Update the specified document in storage.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'description' => 'nullable|string',
        ]);

        $data = [
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ];

        // Update file if new file uploaded
        if ($request->hasFile('file')) {
            // Delete old file
            \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
            
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $data['file_path'] = $file->storeAs('documents', $fileName, 'public');
        }

        $document->update($data);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified document from storage.
     */
    public function destroy(Document $document)
    {
        // Delete file from storage
        \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
        
        // Delete document record
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Download the specified document with dynamic watermark.
     */
    public function download(Document $document)
    {
        $filePath = storage_path('app/public/' . $document->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        $user = Auth::user();
        $downloadTime = now();
        
        // Log download
        \App\Models\DownloadLog::create([
            'document_id' => $document->id,
            'user_id' => $user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'downloaded_at' => $downloadTime,
        ]);

        // Create watermarked PDF
        $watermarkedPdf = $this->createWatermarkedPdf(
            $filePath,
            $document,
            $user,
            $downloadTime
        );

        // Return watermarked PDF as download
        return response($watermarkedPdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $document->title . '.pdf"');
    }

    /**
     * Create watermarked PDF with user info and QR code.
     */
    private function createWatermarkedPdf(string $filePath, Document $document, $user, $downloadTime): string
    {
        // Create FPDI instance
        $pdf = new \setasign\Fpdi\Fpdi();
        
        // Get page count from original PDF
        $pageCount = $pdf->setSourceFile($filePath);
        
        // Generate QR code image using endroid/qr-code (uses GD, no imagick needed)
        $verificationUrl = url('/verify/' . $document->unique_hash);
        $qrCodePath = storage_path('app/temp/qr_' . $document->unique_hash . '.png');
        
        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        // Generate QR code as PNG file using endroid/qr-code
        $qrCode = \Endroid\QrCode\QrCode::create($verificationUrl)
            ->setSize(160)
            ->setMargin(10);
        
        $writer = new \Endroid\QrCode\Writer\PngWriter();
        $result = $writer->write($qrCode);
        $result->saveToFile($qrCodePath);
        
        // Watermark text
        $watermarkText = "Diunduh oleh: " . $user->name . " | " . $downloadTime->format('d-m-Y H:i:s');
        
        // Process each page
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            // Import page from original PDF
            $templateId = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($templateId);
            
            // Add page with same orientation
            $orientation = ($size['width'] > $size['height']) ? 'L' : 'P';
            $pdf->AddPage($orientation, [$size['width'], $size['height']]);
            
            // Use the imported page as template
            $pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
            
            // Add diagonal watermark text
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->SetTextColor(128, 128, 128); // Gray color
            
            // Calculate center position for diagonal text
            $centerX = $size['width'] / 2;
            $centerY = $size['height'] / 2;
            
            // Rotate and add text (simulated diagonal by positioning)
            $pdf->SetXY(10, $size['height'] - 15);
            $pdf->SetFontSize(8);
            $pdf->SetTextColor(100, 100, 100);
            $pdf->Cell(0, 5, $watermarkText, 0, 0, 'L');
            
            // Add semi-transparent diagonal watermark in center
            $pdf->SetFont('Helvetica', 'B', 30);
            $pdf->SetTextColor(200, 200, 200); // Light gray
            $pdf->SetXY($centerX - 60, $centerY);
            $pdf->Cell(120, 10, 'SALINAN', 0, 0, 'C');
            
            // Add QR code in bottom right corner
            if (file_exists($qrCodePath)) {
                $qrX = $size['width'] - 25; // 25mm from right edge
                $qrY = $size['height'] - 25; // 25mm from bottom
                $pdf->Image($qrCodePath, $qrX, $qrY, 20, 20);
            }
        }
        
        // Clean up temp QR code file
        if (file_exists($qrCodePath)) {
            unlink($qrCodePath);
        }
        
        // Return PDF as string
        return $pdf->Output('S');
    }
}

