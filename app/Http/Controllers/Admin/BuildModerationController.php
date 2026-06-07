<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Build;
use Illuminate\Http\Request;

class BuildModerationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $builds = Build::where('status', $status)
            ->with(['hero', 'user'])
            ->latest()
            ->paginate(15);

        return view('admin.builds.index', compact('builds', 'status'));
    }

    public function approve($id)
    {
        $build = Build::findOrFail($id);
        $build->update(['status' => 'published']);

        return redirect()->back()->with('success', "Build '{$build->title}' approved and published successfully!");
    }

    public function reject(Request $request, $id)
    {
        $build = Build::findOrFail($id);
        $build->update(['status' => 'rejected']);

        return redirect()->back()->with('success', "Build '{$build->title}' rejected successfully.");
    }

    public function destroy($id)
    {
        $build = Build::findOrFail($id);
        $build->delete();

        return redirect()->back()->with('success', 'Build deleted successfully.');
    }
}
