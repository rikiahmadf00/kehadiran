<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            Kehadiran
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item {{ request()->is('home*') ? 'active' : '' }}">
                <a href="{{url('home')}}" class="nav-link">
                    <i class="link-icon" data-feather="box"></i>
                    <span class="link-title">Home</span>
                </a>
            </li>
            <!--<li class="nav-item {{ request()->is('report*') ? 'active' : '' }}">-->
            <!--    <a href="{{url('/report')}}" class="nav-link">-->
            <!--        <i class="link-icon" data-feather="file-text"></i>-->
            <!--        <span class="link-title">Laporan</span>-->
            <!--    </a>-->
            <!--</li>-->

            <li class="nav-item {{ request()->is('agenda*') ? 'active' : '' }}">
                <a href="{{url('/agenda')}}" class="nav-link">
                    <i class="link-icon" data-feather="calendar"></i>
                    <span class="link-title">Agenda</span>
                </a>
            </li>
            @if(Auth::user()->level == 'ADMIN')
            @if(in_array(Auth::user()->id, array(5,38)))
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#koperasi" role="button" aria-expanded="false" aria-controls="koperasi">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Koperasi</span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="koperasi">
                <ul class="nav sub-menu">
                    <li class="nav-item">
                        <a href="{{url('koperasi/dashboard-utama')}}" class="nav-link">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{url('koperasi/dashboard')}}" class="nav-link">Dashboard Pengurus</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{url('koperasi/dashboard-pengawas')}}" class="nav-link">Dashboard Pengawas</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{url('koperasi/dashboard-pemilihan')}}" class="nav-link">Dashboard Pemilihan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{url('report/1250/show')}}" class="nav-link">Pendaftaran</a>
                    </li>
                </ul>
                </div>
            </li>
            @endif
            @if(in_array(Auth::user()->id, array(5,38)))
            <li class="nav-item {{ request()->is('kla*') ? 'active' : '' }}">
                <a href="{{url('/kla')}}" class="nav-link">
                    <i class="link-icon" data-feather="calendar"></i>
                    <span class="link-title">KLA</span>
                </a>
            </li>
            @endif
            <li class="nav-category nav-item">Master</li>
            <li class="nav-item {{ request()->is('user*') ? 'active' : '' }}">
                <a href="{{url('/user')}}" class="nav-link">
                    <i class="link-icon" data-feather="calendar"></i>
                    <span class="link-title">User</span>
                </a>
            </li>
            <li class="nav-item {{ request()->is('bank*') ? 'active' : '' }}">
                <a href="{{url('/bank')}}" class="nav-link">
                    <i class="link-icon" data-feather="calendar"></i>
                    <span class="link-title">Bank</span>
                </a>
            </li>
            @endif
        </ul>
    </div>
</nav>