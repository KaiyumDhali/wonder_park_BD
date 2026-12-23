<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Header bell er announcement notification. Employee shudhu nijer notice dekhbe.
// announcement_details.status: 1 = notun (pora hoyni), 2 = pora hoyeche
class AnnouncementNotificationController extends Controller
{
    public function index()
    {
        $items = $this->mine()
            ->where('a.start_date', '>=', Carbon::today()->subDays(30)->toDateString())
            ->orderByDesc('a.id')
            ->get(['a.id', 'a.title', 'a.start_date', 'd.status'])
            ->unique('id')->values();

        return response()->json([
            'unread' => $items->where('status', '!=', 2)->count(),
            'items' => $items->take(20)->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->title,
                'date' => Carbon::parse($a->start_date)->format('d M Y'),
                'new' => $a->status != 2,
                'url' => route('announcement_notifications.show', $a->id),
            ])->values(),
        ]);
    }

    public function show($id)
    {
        $announcement = $this->find($id);
        DB::table('announcement_details')->where('announcement_id', $id)
            ->where('employee_id', $this->employeeId())->update(['status' => 2]);

        return view('pages.hradmin.announcement.notice', compact('announcement'));
    }

    public function file($id)
    {
        $path = $this->find($id)->file_path;
        abort_unless($path && Storage::exists($path), 404);

        return Storage::download($path);
    }

    private function find($id)
    {
        $announcement = $this->mine()->where('a.id', $id)->first(['a.*']);
        abort_unless($announcement, 404);

        return $announcement;
    }

    private function mine()
    {
        return DB::table('announcements as a')
            ->join('announcement_details as d', 'd.announcement_id', '=', 'a.id')
            ->where('d.employee_id', $this->employeeId())
            ->where('a.start_date', '<=', Carbon::today()->toDateString());
    }

    // Login user er sathe employee link: employees.user_id
    private function employeeId(): int
    {
        return (int) Employee::where('user_id', Auth::id())->value('id');
    }
}
