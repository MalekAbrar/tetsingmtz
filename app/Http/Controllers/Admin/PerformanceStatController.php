<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PerformanceStat;
class PerformanceStatController extends Controller
{
   public function index() {
    $stats = PerformanceStat::all();
    return view('admin.performance_stats.index', compact('stats'));
}

public function create() {
    return view('admin.performance_stats.create');
}

public function store(Request $request) {
    PerformanceStat::create($request->all());
    return redirect()->route('admin.performance-stats.index')->with('success', 'Stat added.');
}

public function edit($id) {
    $stat = PerformanceStat::findOrFail($id);
    return view('admin.performance_stats.edit', compact('stat'));
}

public function update(Request $request, $id) {
    $stat = PerformanceStat::findOrFail($id);
    $stat->update($request->all());
    return redirect()->route('admin.performance-stats.index')->with('success', 'Stat updated.');
}

public function destroy($id) {
    PerformanceStat::destroy($id);
    return back()->with('success', 'Deleted.');
}
}
