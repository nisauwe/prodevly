<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar" style="background: linear-gradient(-148deg, #DBECF4, #D0F0FF, #93B4DD);">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('images/Prodevly logo.png') }}" alt="Logo" width="50" height="50">
        </div>
        <div class="sidebar-brand-text ms-0" 
            style="text-transform: none; font-family: 'Franklin Gothic Heavy'; font-size: 25px; font-weight: normal; color:#383D8C; margin-right: 15px;">
            Prodevly
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-15">

    <!-- Nav Item - New -->
    <style>
        .create-project-box {
            display: block;
            width: 180px !important; /* ✅ Ubah ukuran box di sini */
            height: 65px;  /* ✅ Tinggi box */
            background-color: #EAF3FC;
            border-radius: 12px;
            text-decoration: none;
            color: #383D8C;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s ease;
            padding: 10px;
            overflow: hidden;
            margin-left: 22px;
        }
    
        .create-project-box:hover {
            background-color: #dceaf8;
        }

        .box-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-right: 3px;
            height: 100%;
        }

        .create-text {
            line-height: 1.2;
            font-size: 16px;
            margin-left: 10px;
            color: #383D8C;
        }

        .create-icon {
            font-size: 26px !important; /* Ukuran plus */
            color: #383D8C;
        }
    </style>

    <li class="nav-item active">
        <a class="nav-link create-project-box" href="{{ route ('staff.progress.create') }}">
            <div class="box-content">
                <div class="create-text">
                    Upload progress
                </div>
                <i class="fas fa-plus-circle create-icon"></i>
            </div>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="/" style="color: #383D8C;">
            <i class="fas fa-fw fa-tachometer-alt" style="color: #383D8C;"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Nav Item - Task -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('staff.task.index') }}" style="color: #383D8C;">
            <i class="fas fa-fw fa-users" style="color: #383D8C;"></i>
            <span>Task</span></a>
    </li>

    <!-- Project Leader: hanya muncul jika user adalah ketua tim -->
    @if($isLeader && $ledProjects->count() > 0)
        <li class="nav-item active">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProjectLeader"
            aria-expanded="true" aria-controls="collapseProjectLeader" style="color: #383D8C;">
            <i class="fas fa-fw fa-cog" style="color: #383D8C;"></i>
            <span>Project Leader</span>
            </a>
            <div id="collapseProjectLeader" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    @foreach($ledProjects as $project)
                        <a class="collapse-item" href="{{ route('leader.project.show', $project->id) }}"
                        style="white-space: normal; word-wrap: break-word; color: #383D8C; font-weight: 600;">
                            {{ $project->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </li>
    @endif

    <!-- Project List (hanya proyek anggota, kecuali yang dipimpin) -->
    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProjectList"
           aria-expanded="true" aria-controls="collapseProjectList" style="color: #383D8C;">
            <i class="fas fa-fw fa-cog" style="color: #383D8C;"></i>
            <span>Project List</span>
        </a>
        <div id="collapseProjectList" class="collapse" aria-labelledby="headingProject" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                @forelse($sidebarProjects as $project)
                    <a class="collapse-item" href="{{ route('manager.project.show', $project->id) }}"
                       style="white-space: normal; word-wrap: break-word; color: #383D8C; font-weight: 600;">
                        {{ $project->title }}
                    </a>
                @empty
                    <span class="collapse-item text-muted">No projects found</span>
                @endforelse
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>