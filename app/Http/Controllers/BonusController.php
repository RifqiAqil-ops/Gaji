<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use App\Models\Employee;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    public function index()
    {
        return view('bonuses.index');
    }

    public function getData(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        $query = Bonus::with('employee')
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $bonuses = $query->orderBy('date', 'desc')->paginate(15);

        return response()->json([
            'data' => $bonuses->items(),
            'meta' => [
                'current_page' => $bonuses->currentPage(),
                'last_page'    => $bonuses->lastPage(),
                'from'         => $bonuses->firstItem(),
                'to'           => $bonuses->lastItem(),
                'total'        => $bonuses->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|string|max:100',
            'amount'      => 'required|numeric|min:1',
            'date'        => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        $bonus = Bonus::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Bonus berhasil ditambahkan.',
            'data'    => $bonus->load('employee'),
        ]);
    }

    public function show(Bonus $bonus)
    {
        return response()->json($bonus->load('employee'));
    }

    public function update(Request $request, Bonus $bonus)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|string|max:100',
            'amount'      => 'required|numeric|min:1',
            'date'        => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        $bonus->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Bonus berhasil diperbarui.',
            'data'    => $bonus->load('employee'),
        ]);
    }

    public function destroy(Bonus $bonus)
    {
        $bonus->delete();
        return response()->json(['success' => true, 'message' => 'Bonus berhasil dihapus.']);
    }

    public function getBonusTypes()
    {
        $types = [
            'Kinerja',
            'Kehadiran',
            'Lembur',
            'THR',
            'Tahunan',
            'Proyek',
            'Lainnya',
        ];
        return response()->json($types);
    }
}
