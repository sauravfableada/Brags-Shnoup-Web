<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show(Request $request, $id)
    {
        $order = Order::with(['user', 'items'])->findOrFail($id);

        $companyName = Setting::get('invoice_company_name', 'BRAGS & PARTNERS LTD');
        $companyAddress = Setting::get('invoice_company_address', '71–75 Shelton Street, Covent Garden, London, United Kingdom, WC2H 9JQ');
        $companyEmail = Setting::get('site_email', 'support@shnoup.com');
        $vatNumber = Setting::get('invoice_vat_number', 'GB489190935');

        // Resolve logo from Settings
        $logoUrl = Setting::get('site_logo', '');
        $logoBase64 = '';

        if (!empty($logoUrl)) {
            try {
                $path = parse_url($logoUrl, PHP_URL_PATH);
                if ($path && str_starts_with($path, '/storage/')) {
                    $relativePath = substr($path, strlen('/storage/'));
                    $localPath = storage_path('app/public/' . $relativePath);
                } else {
                    $localPath = public_path($path);
                }

                if (file_exists($localPath)) {
                    $logoData = file_get_contents($localPath);
                    $type = pathinfo($localPath, PATHINFO_EXTENSION) ?: 'png';
                    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                }
            } catch (\Exception $e) {
                // Ignore exception and use fallback
            }
        }

        if (!$request->query('pdf') && !$request->query('download')) {
            return view('invoices.show', [
                'order'          => $order,
                'user'           => $order->user,
                'companyName'    => $companyName,
                'companyAddress' => $companyAddress,
                'companyEmail'   => $companyEmail,
                'vatNumber'      => $vatNumber,
                'logoUrl'        => $logoUrl
            ]);
        }

        // Generate PDF
        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'user' => $order->user,
            'companyName' => $companyName,
            'companyAddress' => $companyAddress,
            'companyEmail' => $companyEmail,
            'vatNumber' => $vatNumber,
            'logoBase64' => $logoBase64
        ]);

        if ($request->query('download') == 1) {
            return $pdf->download('invoice-' . $order->id . '.pdf');
        }

        return $pdf->stream('invoice-' . $order->id . '.pdf');
    }
}
