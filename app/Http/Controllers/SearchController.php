<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SearchController extends Controller
{
    public function search(Request $request) {
        $request->validate([
            'term' => 'required|string|min:3',
            'model' => 'required|string',
            'display_column' => 'required|string',
            'value_column' => 'required|string',
        ]);

        $searchTerm = $request->input('term');
        $modelType = $request->input('model');
        $displayColumn = $request->input('display_column');
        $valueColumn = $request->input('value_column');

        $tableName = '';

        switch ($modelType) {
            case 'patients' :
                $tableName = 'patients';
                break;
            default :
                return response()->json([]);
        }

        if (!Schema::hasColumns($tableName, [$displayColumn, $valueColumn])) {
            Log::error("Search query attempted on non exsitent columns", [
                'table' => $tableName,
                'column_requested' => [$displayColumn, $valueColumn],
            ]);
            return response()->json([]);
        }

        try {
            //code...
            $insearch = strtoupper($searchTerm);
            $results = DB::table($tableName)
                ->where(function(Builder $query) use ($insearch, $displayColumn, $valueColumn) {
                    $query->whereRaw("UPPER({$displayColumn}) LIKE ?", ["%{$insearch}%"])
                        ->orWhereRaw("UPPER({$valueColumn}) LIKE ?", ["%{$insearch}%"]);
                })
                ->select($valueColumn, $displayColumn)
                ->limit(10)->get();
    
            return response()->json($results);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([]);
        }
    }
}
