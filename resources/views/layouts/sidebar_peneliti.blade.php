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
        @can('Peneliti-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.list') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list"></i></span>
                <span class="pc-mtext">Daftar Permintaan</span>
            </a>
        </li>
        @endcan
        @can('Peneliti-Ethics-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.list.ethics') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list-check"></i></span>
                <span class="pc-mtext">Review Ethic</span>
            </a>
        </li>
        @endcan

        <li class="pc-item">
            <a href="{{ route('peneliti.approval-supervisor') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-clipboard-check"></i></span>
                <span class="pc-mtext">Approval Supervisor</span>
            </a>
        </li>

        @can('Peneliti-Master-List')
        <li class="pc-item pc-caption">
            <label>Master</label>
            <i class="ti ti-dashboard"></i>
        </li>
        @endcan
        @can('Peneliti-Master-Tarif-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.master.tarif') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-receipt-2"></i></span>
                <span class="pc-mtext">Tarif Penelitian</span>
            </a>
        </li>
        @endcan
        @can('Peneliti-Master-Template-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.master.template') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-checks"></i></span>
                <span class="pc-mtext">Template Telaah Proposal</span>
            </a>
        </li>
        @endcan
        @can('Peneliti-Master-EthicTemplate-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.master.ethic_template') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-checks"></i></span>
                <span class="pc-mtext">Template Telaah Ethic</span>
            </a>
        </li>
        @endcan
        @can('Peneliti-Master-Document-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.master.document') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-file-diff"></i></span>
                <span class="pc-mtext">Master Dokumen</span>
            </a>
        </li>
        @endcan
        @can('Peneliti-Master-Survey-List')
        <li class="pc-item">
            <a href="{{ route('peneliti.master.survey') }}" class="pc-link">
                <span class="pc-micon"><i class="ti ti-click"></i></span>
                <span class="pc-mtext">Master Survei</span>
            </a>
        </li>
        @endcan
    </ul>
</div>
