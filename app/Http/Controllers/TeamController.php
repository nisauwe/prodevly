<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // ✅ TAMBAHKIN INI

class TeamController extends Controller
{
    /* --------  FORM CREATE  -------- */
    public function create()
    {
        $manager = Auth::user();

        // Project yang dikelola manager & belum punya tim
        $projects = Project::where('manager_id', $manager->id)
                           ->doesntHave('teams')
                           ->get();

        // Semua user ber-role staff
        $staff = User::where('role', 'staff')->get();

        return view('manager.team.create', compact('projects', 'staff'));
    }

    /* --------  STORE  -------- */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id|unique:teams,project_id',
            'members'    => 'required|array|min:1',
            'members.*'  => 'exists:users,id',
            'leader_id'  => 'required|exists:users,id',
        ]);

        // Validasi bahwa semua anggota adalah staff
        $invalid = User::whereIn('id', $request->members)
                       ->where('role', '!=', 'staff')
                       ->exists();

        if ($invalid) {
            return back()->withErrors(['members' => 'Hanya user ber-role staff yang boleh dipilih.']);
        }

        // Validasi bahwa leader_id termasuk dalam members
        if (!in_array($request->leader_id, $request->members)) {
            return back()->withErrors(['leader_id' => 'Ketua tim harus termasuk dalam anggota tim.']);
        }

        $project = Project::findOrFail($request->project_id);

        try {
            DB::beginTransaction();

            // ✅ Simpan team dengan leader_id
            $team = Team::create([
                'project_id'  => $project->id,
                'manager_id'  => Auth::id(),
                'leader_id'   => $request->leader_id,
                'description' => $project->description,
            ]);

            // ✅ Tambahkan semua anggota ke tabel pivot (termasuk leader)
            $team->members()->attach($request->members);

            // ✅ Update status project menjadi in_progress (jika kolom status ada)
            if (Schema::hasColumn('projects', 'status')) {
                $project->update(['status' => 'in_progress']);
            }

            // ✅ Buat notifikasi untuk founder (jika ada)
            if ($project->founder_id) {
                Notification::create([
                    'user_id'        => $project->founder_id,
                    'role'           => 'founder',
                    'action'         => 'tim_dibuat',
                    'project_title'  => $project->title,
                    'message'        => "Tim untuk proyek '{$project->title}' telah dibuat oleh manager.",
                ]);
            }

            // ✅ Buat notifikasi untuk leader
            Notification::create([
                'user_id'        => $request->leader_id,
                'role'           => 'staff',
                'action'         => 'ditunjuk_leader',
                'project_title'  => $project->title,
                'message'        => "Anda telah ditunjuk sebagai ketua tim untuk proyek '{$project->title}'.",
            ]);

            // ✅ Buat notifikasi untuk anggota tim
            foreach ($request->members as $memberId) {
                if ($memberId != $request->leader_id) {
                    Notification::create([
                        'user_id'        => $memberId,
                        'role'           => 'staff',
                        'action'         => 'ditambahkan_tim',
                        'project_title'  => $project->title,
                        'message'        => "Anda telah ditambahkan ke tim proyek '{$project->title}'.",
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('manager.team.show', $team->id)
                ->with('success', 'Tim berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat tim: ' . $e->getMessage());
        }
    }

    /* --------  SHOW  -------- */
    public function show($id)
    {
        // ✅ Ambil tim beserta project, manager, leader, dan members
        $team = Team::with(['project', 'manager', 'leader', 'members'])
                    ->findOrFail($id);

        // Pastikan hanya manager yang mengelola project ini yang bisa melihat
        if ($team->manager_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('manager.team.show', compact('team'));
    }

    /* --------  INDEX (List Teams)  -------- */
    public function index()
    {
        $managerId = Auth::id();

        $teams = Team::with(['project', 'leader', 'members'])
                    ->where('manager_id', $managerId)
                    ->latest()
                    ->get();

        return view('manager.team.index', compact('teams'));
    }

    /* --------  EDIT  -------- */
    public function edit($id)
    {
        $team = Team::with(['project', 'members'])
                    ->where('manager_id', Auth::id())
                    ->findOrFail($id);

        $staff = User::where('role', 'staff')->get();

        return view('manager.team.edit', compact('team', 'staff'));
    }

    /* --------  UPDATE  -------- */
    public function update(Request $request, $id)
    {
        $team = Team::where('manager_id', Auth::id())->findOrFail($id);

        $request->validate([
            'members'    => 'required|array|min:1',
            'members.*'  => 'exists:users,id',
            'leader_id'  => 'required|exists:users,id',
        ]);

        // Validasi bahwa semua anggota adalah staff
        $invalid = User::whereIn('id', $request->members)
                       ->where('role', '!=', 'staff')
                       ->exists();

        if ($invalid) {
            return back()->withErrors(['members' => 'Hanya user ber-role staff yang boleh dipilih.']);
        }

        // Validasi bahwa leader_id termasuk dalam members
        if (!in_array($request->leader_id, $request->members)) {
            return back()->withErrors(['leader_id' => 'Ketua tim harus termasuk dalam anggota tim.']);
        }

        try {
            DB::beginTransaction();

            // Update leader_id
            $oldLeaderId = $team->leader_id;
            $team->update(['leader_id' => $request->leader_id]);

            // Sync anggota tim
            $team->members()->sync($request->members);

            // Notifikasi jika leader berubah
            if ($oldLeaderId != $request->leader_id) {
                Notification::create([
                    'user_id'        => $request->leader_id,
                    'role'           => 'staff',
                    'action'         => 'ditunjuk_leader',
                    'project_title'  => $team->project->title,
                    'message'        => "Anda telah ditunjuk sebagai ketua tim untuk proyek '{$team->project->title}'.",
                ]);
            }

            // Notifikasi untuk anggota baru
            $currentMembers = $team->members->pluck('id')->toArray();
            $newMembers = array_diff($request->members, $currentMembers);

            foreach ($newMembers as $newMemberId) {
                if ($newMemberId != $request->leader_id) {
                    Notification::create([
                        'user_id'        => $newMemberId,
                        'role'           => 'staff',
                        'action'         => 'ditambahkan_tim',
                        'project_title'  => $team->project->title,
                        'message'        => "Anda telah ditambahkan ke tim proyek '{$team->project->title}'.",
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('manager.team.show', $team->id)
                ->with('success', 'Tim berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui tim: ' . $e->getMessage());
        }
    }

    /* --------  DESTROY  -------- */
    public function destroy($id)
    {
        $team = Team::where('manager_id', Auth::id())->findOrFail($id);

        try {
            DB::beginTransaction();

            // ✅ Kembalikan status project ke planning (jika kolom status ada)
            if (Schema::hasColumn('projects', 'status')) {
                $team->project()->update(['status' => 'planning']);
            }

            // Hapus team
            $team->delete();

            DB::commit();

            return redirect()
                ->route('manager.team.index')
                ->with('success', 'Tim berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus tim: ' . $e->getMessage());
        }
    }
}