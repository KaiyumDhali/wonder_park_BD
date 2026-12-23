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
            ->orderByDesc('a.id')
            ->get(['a.id', 'a.title', 'a.start_date', 'a.end_date', 'd.status'])
            ->unique('id')->values();

        return response()->json([
            'unread' => $items->where('status', '!=', 2)->count(),
            'items' => $items->take(20)->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->title,
                'date' => Carbon::parse($a->start_date)->format('d M Y')
                    . ($a->end_date && $a->end_date !== $a->start_date ? ' - ' . Carbon::parse($a->end_date)->format('d M Y') : ''),
                'new' => $a->status != 2,
                'url' => route('my.notices.show', $a->id),
            ])->values(),
        ]);
    }

    public function show($id)
    {
        $announcement = $this->find($id);
        DB::table('announcement_details')->where('announcement_id', $id)
            ->where('employee_id', $this->employeeId())->update(['status' => 2]);

        $path = $announcement->file_path;
        $hasFile = $path && Storage::exists($path);
        $preview = $hasFile ? $this->previewType($path) : null;

        return view('pages.hradmin.announcement.notice', compact('announcement', 'hasFile', 'preview'));
    }

    public function file($id)
    {
        $path = $this->find($id)->file_path;
        abort_unless($path && Storage::exists($path), 404);

        // ?view=1 hole page er moddhe dekhabe, na hole download
        if (request()->boolean('view') && $this->previewType($path)) {
            return Storage::response($path, basename($path), ['X-Content-Type-Options' => 'nosniff']);
        }

        return Storage::download($path);
    }

    // Shudhu PDF ar chobi browser e khola nirapod. Baki file download hobe
    private function previewType(string $path): ?string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            return 'pdf';
        }

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) ? 'image' : null;
    }

    private function find($id)
    {
        $announcement = $this->mine()->where('a.id', $id)->first(['a.*']);
        abort_unless($announcement, 404);

        return $announcement;
    }

    // Visible From theke Visible To porjonto. To date na thakle 30 din
    private function mine()
    {
        $today = Carbon::today()->toDateString();

        return DB::table('announcements as a')
            ->join('announcement_details as d', 'd.announcement_id', '=', 'a.id')
            ->where('d.employee_id', $this->employeeId())
            ->where('a.start_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->where('a.end_date', '>=', $today)
                    ->orWhere(function ($q) {
                        $q->whereNull('a.end_date')
                            ->where('a.start_date', '>=', Carbon::today()->subDays(30)->toDateString());
                    });
            });
    }

    // Login user er sathe employee link: employees.user_id
    private function employeeId(): int
    {
        return (int) Employee::where('user_id', Auth::id())->value('id');
    }
}
