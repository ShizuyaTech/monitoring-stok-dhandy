<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StockMovement;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movements = StockMovement::with(['product', 'user'])
            ->orderBy('movement_date', 'desc')
            ->paginate(15);
        return view('stock-movements.index', compact('movements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('stock-movements.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable',
            'movement_date' => 'required|date',
        ]);

        $validated['user_id'] = Auth::id();

        // Update product stock
        $product = Product::findOrFail($validated['product_id']);
        if ($validated['type'] === 'in') {
            $product->stock += $validated['quantity'];
        } else {
            if ($product->stock < $validated['quantity']) {
                return back()->withErrors(['quantity' => 'Stok tidak mencukupi.']);
            }
            $product->stock -= $validated['quantity'];
        }
        $product->save();

        StockMovement::create($validated);

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load(['product', 'user']);
        return view('stock-movements.show', compact('stockMovement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockMovement $stockMovement)
    {
        $products = Product::all();
        return view('stock-movements.edit', compact('stockMovement', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockMovement $stockMovement)
    {
        // For simplicity, we won't allow editing stock movements
        // In a real app, you'd need to reversethe original change and apply the new one
        return redirect()->route('stock-movements.index')
            ->with('info', 'Edit pergerakan stok tidak diizinkan untuk menjaga integritas data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockMovement $stockMovement)
    {
        // Reverse the stock change
        $product = $stockMovement->product;
        if ($stockMovement->type === 'in') {
            $product->stock -= $stockMovement->quantity;
        } else {
            $product->stock += $stockMovement->quantity;
        }
        $product->save();

        $stockMovement->delete();

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil dihapus dan stok telah dikembalikan.');
    }

    /**
     * Export stock movements to Excel
     */
    public function exportExcel()
    {
        $movements = StockMovement::with(['product.category', 'user'])
            ->orderBy('movement_date', 'desc')
            ->get();
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set header
        $sheet->setCellValue('A1', 'Tanggal');
        $sheet->setCellValue('B1', 'Kode Produk');
        $sheet->setCellValue('C1', 'Nama Produk');
        $sheet->setCellValue('D1', 'Kategori');
        $sheet->setCellValue('E1', 'Tipe');
        $sheet->setCellValue('F1', 'Jumlah');
        $sheet->setCellValue('G1', 'Satuan');
        $sheet->setCellValue('H1', 'Catatan');
        $sheet->setCellValue('I1', 'User');
        
        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);
        
        // Fill data
        $row = 2;
        foreach ($movements as $movement) {
            $sheet->setCellValue('A' . $row, $movement->movement_date->format('d/m/Y H:i'));
            $sheet->setCellValue('B' . $row, $movement->product->code);
            $sheet->setCellValue('C' . $row, $movement->product->name);
            $sheet->setCellValue('D' . $row, $movement->product->category->name);
            $sheet->setCellValue('E' . $row, $movement->type === 'in' ? 'Masuk' : 'Keluar');
            $sheet->setCellValue('F' . $row, $movement->quantity);
            $sheet->setCellValue('G' . $row, $movement->product->unit);
            $sheet->setCellValue('H' . $row, $movement->notes ?? '-');
            $sheet->setCellValue('I' . $row, $movement->user->name);
            
            // Color row based on type
            if ($movement->type === 'in') {
                $sheet->getStyle('E' . $row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E6F7E6');
            } else {
                $sheet->getStyle('E' . $row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFE6E6');
            }
            
            $row++;
        }
        
        // Auto size columns
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Export
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'stock_movements_' . date('Y-m-d_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Export stock movements to PDF
     */
    public function exportPdf()
    {
        $movements = StockMovement::with(['product.category', 'user'])
            ->orderBy('movement_date', 'desc')
            ->get();
        
        $pdf = Pdf::loadView('stock-movements.pdf', compact('movements'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('stock_movements_' . date('Y-m-d_His') . '.pdf');
    }
}
