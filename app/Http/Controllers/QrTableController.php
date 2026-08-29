<?php

namespace App\Http\Controllers;

use App\Models\QrTable;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class QrTableController extends Controller
{
    public function index()
    {
        $tables = QrTable::all();

        return view('admin.tables.index', compact('tables'));
    }


    public function create()
    {
        return view('admin.tables.create');
    }



public function edit($id)
{
    $table = QrTable::findOrFail($id);

    return view('admin.tables.edit', compact('table'));
}


public function update(Request $request, $id)
{
    $table = QrTable::findOrFail($id);

    $request->validate([
        'table_number' => 'required|string|max:255|unique:qr_tables,table_number,' . $id,
        'status' => 'required|in:available,occupied',
    ]);

    $table->update([
        'table_number' => $request->table_number,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('admin.tables.index')
        ->with('success', 'Table updated successfully.');
}


public function destroy($id)
{
    $table = QrTable::findOrFail($id);

    $table->delete();

    return redirect()
        ->route('admin.tables.index')
        ->with('success', 'Table deleted successfully.');
}




    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:50|unique:qr_tables,table_number',
        ]);

        QrTable::create([
            'table_number' => $request->table_number,
            'status' => 'available',
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Table created successfully.');
    }


    public function downloadQr(QrTable $table)
{
    $publicUrl = rtrim(config('app.url'), '/')
        . '/dine-in/table/'
        . urlencode($table->table_number);

    $qrCode = QrCode::size(300)->generate($publicUrl);

    return response($qrCode)
        ->header('Content-Type', 'image/svg+xml')
        ->header(
            'Content-Disposition',
            'attachment; filename="Table-' .
            $table->table_number .
            '-QR.svg"'
        );
}
}