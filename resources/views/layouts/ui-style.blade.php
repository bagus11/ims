{{-- Gaya bersama untuk halaman dan pop up yang sudah dirombak (kelas .trx-* dan .ui-*) --}}
<style>

    .trx-modal .modal-header { align-items: center; padding: 14px 20px; }
    .trx-modal .modal-title { font-size: 14px; font-weight: bold; }
    .trx-modal .modal-body { padding: 16px 20px; font-size: 11px; }
    .trx-modal .modal-footer { padding: 10px 20px; }
    .trx-modal .modal-footer .btn { font-size: 10px; }
    .trx-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

    .trx-tag {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 9px;
        font-weight: 500;
        white-space: nowrap;
        background: #e9ecef;
        color: #495057;
    }
    .trx-tag-progress { background: #e1ebf0; color: #34505d; }
    .trx-tag-revision { background: #fff3cd; color: #856404; }
    .trx-tag-done { background: #d4edda; color: #155724; }
    .trx-tag-reject { background: #f8d7da; color: #721c24; }

    .btn.trx-btn-primary { background: #6B92A4; border-color: #6B92A4; color: #fff; }
    .btn.trx-btn-primary:hover, .btn.trx-btn-primary:focus { background: #587d8e; border-color: #587d8e; color: #fff; }

    .trx-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 20px;
        margin: 0 0 4px;
    }
    .trx-meta dt { margin-bottom: 1px; font-size: 9px; font-weight: 600; color: #6c757d; }
    .trx-meta dd { margin: 0; font-size: 11px; overflow-wrap: anywhere; }
    .trx-meta dd a { color: #34505d; text-decoration: underline; }
    .trx-meta-wide { grid-column: 1 / -1; }
    .trx-remark { white-space: pre-line; }

    .trx-section {
        margin-top: 18px;
        padding-bottom: 6px;
        font-size: 11px;
        font-weight: 600;
        border-bottom: 2px solid #6B92A4;
    }
    .trx-section span { margin-left: 6px; font-weight: normal; color: #6c757d; }

    .table.trx-table { margin-bottom: 0; }
    .table.trx-table thead th, .table.trx-table td { padding: 6px 8px !important; text-align: left; }
    .table.trx-table thead th.text-right, .table.trx-table td.text-right { text-align: right; }
    .table.trx-table thead th {
        border-top: none;
        border-bottom: 1px solid #dee2e6;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
        white-space: nowrap;
    }
    .table.trx-table td { font-size: 10px; vertical-align: middle; }
    .trx-table .trx-num { width: 36px; color: #6c757d; }
    .trx-table .trx-empty { padding: 14px 0; text-align: center; color: #6c757d; }

    .trx-steps {
        display: flex;
        margin: 0;
        padding: 16px 0 6px 3px;
        list-style: none;
        overflow-x: auto;
    }
    .trx-step {
        position: relative;
        flex: 1 0 150px;
        padding: 22px 14px 0 0;
        font-size: 10px;
    }
    .trx-step::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        width: 12px;
        height: 12px;
        border: 2px solid #6B92A4;
        border-radius: 50%;
        background: #6B92A4;
    }
    .trx-step::after {
        content: '';
        position: absolute;
        top: 5px;
        left: 12px;
        right: 0;
        height: 2px;
        background: #6B92A4;
    }
    .trx-step:last-child::after { display: none; }
    .trx-step.to-pending::after { background: #d5dde1; }
    .trx-step.is-current::before { box-shadow: 0 0 0 3px rgba(107, 146, 164, .3); }
    .trx-step.is-reject::before { border-color: #c0392b; background: #c0392b; }
    .trx-step.is-reject.is-current::before { box-shadow: 0 0 0 3px rgba(192, 57, 43, .25); }
    .trx-step.is-pending::before { border-color: #b3c2c9; background: #fff; }
    .trx-step.is-pending { color: #6c757d; }
    .trx-step-status { font-size: 11px; font-weight: 600; }
    .trx-step-status span { margin-left: 4px; font-size: 9px; font-weight: normal; color: #6c757d; }
    .trx-step.is-reject .trx-step-status, .trx-step.is-reject .trx-step-status span { color: #a3261c; }
    .trx-step-pic { margin-top: 2px; }
    .trx-step-time { color: #6c757d; font-size: 9px; }
    .trx-step-note {
        display: -webkit-box;
        margin-top: 4px;
        overflow: hidden;
        color: #495057;
        font-size: 9px;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .trx-form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 20px; }
    .trx-form-row-wide { grid-column: 1 / -1; }
    .trx-modal label { display: block; margin-bottom: 2px; font-size: 9px; font-weight: 600; color: #6c757d; }
    .trx-modal .form-control { font-size: 11px; }
    .trx-modal .message_error { display: block; font-size: 9px; color: #c0392b; }

    @media (max-width: 767.98px) {
        .trx-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .trx-form-row { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 575.98px) {
        .trx-steps { flex-direction: column; overflow: visible; }
        .trx-step { flex: none; padding: 0 0 16px 24px; }
        .trx-step:last-child { padding-bottom: 0; }
        .trx-step::after { top: 12px; bottom: 0; left: 5px; right: auto; width: 2px; height: auto; }
    }
    .trx-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
        margin-bottom: 16px;
    }
    .trx-field label {
        display: block;
        margin-bottom: 2px;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
    }
    .trx-field input { width: 140px; font-size: 10px; height: 35px; }
    .trx-field-select { width: 190px; }
    .trx-toolbar-actions { display: flex; gap: 6px; margin-left: auto; }
    .trx-toolbar-actions .btn { font-size: 10px; height: 35px; }
    .table.trx-list thead th {
        font-size: 9px;
        vertical-align: middle;
        border-bottom-width: 1px;
        background-color: #f8f9fa;
    }
    .table.trx-list td { font-size: 9px; vertical-align: middle; }
    .trx-list .btn { padding: 2px 10px; font-size: 9px; }
    @media (max-width: 767.98px) {
        .trx-field, .trx-field-select, .trx-field input { width: 100%; }
        .trx-toolbar-actions { margin-left: 0; }
    }
    .trx-remark-editor .note-editor { margin-bottom: 0; }
    .trx-remark-editor .note-editable { height: 110px !important; font-size: 11px; }
    .trx-item-entry {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.6fr) 90px 90px auto;
        align-items: start;
        gap: 10px;
        margin: 12px 0 14px;
    }
    .trx-item-entry .form-control { height: 35px; }
    .trx-item-add { padding-top: 16px; }
    .trx-item-add .btn { height: 35px; font-size: 10px; white-space: nowrap; }
    .trx-table .btn-link { padding: 0 4px; font-size: 10px; color: #34505d; }
    .trx-table .btn-link.deleteListItem { color: #c0392b; }
    @media (max-width: 767.98px) {
        .trx-item-entry { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .trx-item-select { grid-column: 1 / -1; }
        .trx-item-add { grid-column: 1 / -1; padding-top: 0; }
    }

    /* kartu dan daftar di halaman pengaturan */
    .ui-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; min-height: 49px; }
    .ui-card-head::after { display: none; }
    .ui-card-head .btn { font-size: 10px; background: #fff; border-color: #fff; color: #34505d; }
    .ui-card-head .btn:hover { background: #e9eef1; border-color: #e9eef1; color: #34505d; }
    .table.trx-list .btn-link, .table.trx-table .btn-link { padding: 0 4px; font-size: 10px; color: #34505d; border: 0; }
    .table.trx-list .btn-link.is-danger, .table.trx-table .btn-link.is-danger { color: #c0392b; }
    .ui-form { font-size: 11px; }
    .ui-form label { display: block; margin-bottom: 2px; font-size: 9px; font-weight: 600; color: #6c757d; }
    .ui-form .form-control { font-size: 11px; }
    .ui-form .message_error { display: block; font-size: 9px; color: #c0392b; }
    .ui-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding-top: 12px; }
    .ui-row .btn { font-size: 10px; }
    .ui-modal-role { margin-left: 6px; font-weight: normal; color: #6c757d; }
    .table.trx-list th.ui-check, .table.trx-list td.ui-check { width: 36px; text-align: center; }

    /* ---------- sidebar dan navbar ---------- */
    .ims-sidebar.main-sidebar { background: #21343e; box-shadow: none !important; }
    .ims-sidebar .brand-link {
        display: block;
        height: 57px;
        padding: 9px 12px;
        border-bottom: 1px solid rgba(255, 255, 255, .08) !important;
        background: transparent;
    }
    .ims-sidebar .brand-link > div {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        border-radius: 8px;
        background: #fff;
    }
    .ims-sidebar .brand-link > div[hidden] { display: none; }
    .ims-sidebar .brand-link img { display: block; height: 26px; max-width: 100%; }
    .ims-sidebar .sidebar { padding: 14px 10px 10px; scrollbar-color: #3d5562 transparent; }
    .ims-sidebar .nav-sidebar > .nav-item { margin-bottom: 3px; }
    .ims-sidebar .nav-sidebar .nav-link {
        padding: 9px 12px;
        border-radius: 8px;
        color: #c3d1d8;
        font-size: 12.5px;
        box-shadow: none !important;
    }
    .ims-sidebar .nav-sidebar .nav-link ion-icon {
        width: 18px;
        height: 18px;
        font-size: 18px !important;
        zoom: 1;
        vertical-align: middle;
        color: #8fa8b4;
    }
    .ims-sidebar .nav-sidebar .nav-link p { vertical-align: middle; }
    .ims-sidebar .nav-sidebar .nav-link > p > .right { top: .75rem; color: #8fa8b4; }
    .ims-sidebar .nav-sidebar .nav-link:hover { background: rgba(255, 255, 255, .07); color: #fff; }
    .ims-sidebar .nav-sidebar .nav-link:hover ion-icon { color: #fff; }
    .ims-sidebar .nav-sidebar .nav-link.active,
    .ims-sidebar .nav-sidebar .nav-link.active:hover { background: #6B92A4 !important; color: #fff !important; font-weight: 600; }
    .ims-sidebar .nav-sidebar .nav-link.active ion-icon { color: #fff; }
    .ims-sidebar .nav-sidebar > .nav-item.menu-open > .nav-link { background: transparent; color: #fff; font-weight: 600; }
    .ims-sidebar .nav-sidebar > .nav-item.menu-open > .nav-link ion-icon { color: #fff; }
    .ims-sidebar .nav-treeview { margin: 2px 0 6px; }
    .ims-sidebar .nav-treeview .nav-item { width: 100%; margin-bottom: 1px; }
    .ims-sidebar .nav-sidebar .nav-treeview > .nav-item > .nav-link { padding: 7px 12px 7px 40px; color: #b7c8d0; font-size: 12px; }
    .ims-sidebar .nav-sidebar .nav-treeview > .nav-item > .nav-link:hover { color: #fff; }
    .ims-navbar.main-header { min-height: 57px; border-bottom: 1px solid #e3e9ec; background: #fff; }
    .ims-navbar .nav-link { color: #4a5a63; }
    .ims-navbar #collapse_id { display: flex; align-items: center; height: 40px; font-size: 15px; }
    .ims-navbar .nav-link:hover { color: #1c2b33; }
    .ims-page-title { margin-left: 6px; font-size: 14px; font-weight: 600; color: #1c2b33; }
    .ims-user-menu { display: flex; align-items: center; gap: 10px; padding-top: 4px; padding-bottom: 4px; }
    .ims-avatar {
        display: flex;
        flex: none;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #21343e;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
    }
    .ims-user-text { display: flex; flex-direction: column; line-height: 1.3; text-align: left; }
    .ims-user-name { font-size: 12px; font-weight: 600; color: #1c2b33; }
    .ims-user-role { font-size: 10px; color: #6c757d; }
    .ims-user-dropdown { min-width: 160px; }
    .ims-user-dropdown .dropdown-item { padding: 8px 16px; font-size: 12px !important; }
    @media (max-width: 575.98px) {
        .ims-user-text { display: none; }
    }
</style>
