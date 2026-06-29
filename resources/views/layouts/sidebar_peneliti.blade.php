<div class="navbar-content">
    <ul class="pc-navbar">
        <li class="pc-item">
            <a href="{{ route('peneliti.dashboard') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                <span class="pc-mtext">Dashboard</span>
            </a>
        </li>

        <li class="pc-item pc-caption">
            <label>Menus</label>
            <i class="ti ti-dashboard"></i>
        </li>
        {{-- <li class="pc-item">
            <a href="{{ route('peneliti.register') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-brand-producthunt"></i></span>
                <span class="pc-mtext">Permintaan Masuk</span>
            </a>
        </li> --}}
        <li class="pc-item">
            <a href="{{ route('peneliti.list') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list"></i></span>
                <span class="pc-mtext">Daftar Permintaan</span>
            </a>
        </li>
        <li class="pc-item">
            <a href="{{ route('peneliti.list.ethics') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list-check"></i></span>
                <span class="pc-mtext">Review Ethic</span>
            </a>
        </li>
        <li class="pc-item pc-caption">
            <label>Master</label>
            <i class="ti ti-dashboard"></i>
        </li>
        <li class="pc-item">
            <a href="{{ route('peneliti.master.template') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-checks"></i></span>
                <span class="pc-mtext">Template Telaah Proposal</span>
            </a>
        </li>
    </ul>
</div>
