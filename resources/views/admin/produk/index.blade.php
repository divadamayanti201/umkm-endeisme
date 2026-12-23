<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk | Endeisme</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --red:#b42332;
            --red-dark:#941b28;
            --red-light:#fff0f1;
            --black:#202020;
            --text:#292929;
            --muted:#858585;
            --bg:#f7f7f8;
            --white:#fff;
            --border:#eeeeef;
        }
        * {
            margin:0;
            padding:0;
            box-sizing:border-box
        }
        body {
            font-family:'DM Sans',sans-serif;
            background:var(--bg);
            color:var(--text)
        }
        a {
            text-decoration:none;
            color:inherit
        }
        button,input,select,textarea {
            font-family:inherit
        }
        .sidebar {
            width:260px;
            height:100vh;
            position:fixed;
            inset:0 auto 0 0;
            z-index:100;
            background:var(--black);
            color:#fff;
            padding:25px 17px;
            display:flex;
            flex-direction:column;
            overflow-y:auto;
            transition:transform .3s
        }
        .brand {
            display:flex;
            align-items:center;
            gap:12px;
            padding:3px 8px 25px;
            border-bottom:1px solid #393939
        }
        .brand img {
            width:47px;
            height:47px;
            object-fit:contain;
            background:#fff;
            padding:4px;
            border-radius:10px
        }
        .brand h2 {
            font-size:17px;
            letter-spacing:1.2px;
            font-weight:800
        }
        .brand p {
            color:#a5a5a5;
            font-size:11px;
            margin-top:4px
        }
        .menu-label {
            color:#777;
            font-size:10px;
            font-weight:700;
            letter-spacing:1.5px;
            margin:29px 11px 12px
        }
        .nav-menu {
            display:flex;
            flex-direction:column;
            gap:5px
        }
        .nav-menu a {
            display:flex;
            align-items:center;
            gap:13px;
            padding:12px 13px;
            color:#bcbcbc;
            font-size:13px;
            border-radius:8px;
            transition:.2s
        }
        .nav-menu a:hover {
            background:#303030;
            color:#fff
        }
        .nav-menu a.active {
            background:var(--red);
            color:#fff
        }
        .nav-icon {
            width:21px;
            height:21px;
            display:grid;
            place-items:center
        }
        .nav-icon svg {
            width:18px;
            height:18px;
            stroke-width:1.8
        }
        .sidebar-bottom {
            margin-top:auto;
            border-top:1px solid #393939;
            padding-top:17px
        }
        .logout-button {
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
            background:transparent;
            border:0;
            color:#ffb4ba;
            text-align:left;
            padding:12px 13px;
            border-radius:8px;
            cursor:pointer;
            font-size:13px
        }
        .logout-button:hover {
            background:#352326
        }
        .main {
            margin-left:260px;
            min-height:100vh;
            padding:30px 36px
        }
        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:32px
        }
        .heading {
            display:flex;
            align-items:center;
            gap:13px
        }
        .heading h1 {
            font-size:25px;
            font-weight:800
        }
        .heading p {
            color:var(--muted);
            font-size:12px;
            margin-top:5px
        }
        .mobile-menu {
            display:none;
            width:42px;
            height:42px;
            border:1px solid var(--border);
            background:#fff;
            border-radius:9px;
            cursor:pointer
        }
        .profile {
            display:flex;
            align-items:center;
            gap:11px;
            background:#fff;
            padding:9px 14px;
            border:1px solid var(--border);
            border-radius:10px
        }
        .profile-avatar {
            width:39px;
            height:39px;
            display:grid;
            place-items:center;
            background:var(--red-light);
            color:var(--red);
            border-radius:10px;
            font-weight:800
        }
        .profile-info strong {
            display:block;
            font-size:12px
        }
        .profile-info span {
            color:var(--muted);
            font-size:10px
        }
        .page-intro {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:25px
        }
        .page-intro h2 {
            font-size:19px;
            font-weight:800
        }
        .page-intro p {
            color:var(--muted);
            font-size:11px;
            margin-top:6px;
            line-height:1.6
        }
        .page-actions {
            display:flex;
            align-items:center;
            gap:12px
        }
        .form-pencarian {
            display:flex;
            align-items:center;
            gap:10px
        }
        .input-pencarian {
            width:300px;
            min-height:46px;
            display:flex;
            align-items:center;
            gap:10px;
            background:#fff;
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:0 13px
        }
        .input-pencarian:focus-within {
            border-color:var(--red);
            box-shadow:0 0 0 3px #b4233212
        }
        .input-pencarian>svg {
            width:19px;
            height:19px;
            color:#888;
            flex-shrink:0
        }
        .input-pencarian input {
            width:100%;
            min-width:0;
            border:0;
            outline:0;
            background:transparent;
            font-size:13px
        }
        .hapus-pencarian {
            color:var(--red);
            font-size:11px;
            font-weight:600;
            white-space:nowrap
        }
        .btn-cari,.btn-primary {
            min-height:46px;
            padding:0 18px;
            background:var(--red);
            color:#fff;
            border:0;
            border-radius:9px;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
            white-space:nowrap
        }
        .btn-cari:hover,.btn-primary:hover {
            background:var(--red-dark)
        }
        .btn-primary {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            border-radius:8px
        }
        .btn-primary svg {
            width:17px;
            height:17px
        }
        .alert-success,.alert-error {
            display:flex;
            align-items:flex-start;
            gap:10px;
            padding:14px 17px;
            margin-bottom:18px;
            border-radius:9px;
            font-size:12px
        }
        .alert-success {
            background:#eaf7ef;
            border:1px solid #ccebd7;
            color:#25834c
        }
        .alert-error {
            background:#fff0f1;
            border:1px solid #f2cbd0;
            color:#a51e2c
        }
        .alert-success svg,.alert-error svg {
            width:18px;
            height:18px;
            flex-shrink:0
        }
        .alert-error ul {
            padding-left:18px
        }
        .summary-grid {
            display:grid;
            grid-template-columns:repeat(3,minmax(0,1fr));
            gap:16px;
            margin-bottom:25px
        }
        .summary-card {
            background:#fff;
            border:1px solid var(--border);
            border-radius:12px;
            padding:19px
        }
        .summary-top {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:14px
        }
        .summary-top span {
            color:#777;
            font-size:11px;
            font-weight:600
        }
        .summary-icon {
            width:39px;
            height:39px;
            display:grid;
            place-items:center;
            border-radius:10px;
            background:var(--red-light);
            color:var(--red)
        }
        .summary-icon svg {
            width:20px;
            height:20px
        }
        .summary-number {
            font-size:25px;
            font-weight:800
        }
        .summary-desc {
            color:#999;
            font-size:10px;
            margin-top:4px
        }
        .search-result {
            color:#777;
            font-size:12px;
            margin:0 0 15px
        }
        .search-result strong {
            color:var(--red)
        }
        .product-panel {
            background:#fff;
            border:1px solid var(--border);
            border-radius:13px;
            overflow:hidden
        }
        .panel-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 22px;
            border-bottom:1px solid var(--border);
            gap:12px
        }
        .panel-header h3 {
            font-size:14px;
            font-weight:800
        }
        .panel-header p {
            color:var(--muted);
            font-size:10px;
            margin-top:5px
        }
        .total-label {
            background:var(--red-light);
            color:var(--red);
            padding:7px 11px;
            border-radius:6px;
            font-size:10px;
            font-weight:700;
            white-space:nowrap
        }
        .table-wrapper {
            width:100%;
            overflow-x:auto
        }
        table {
            width:100%;
            border-collapse:collapse;
            min-width:950px
        }
        thead {
            background:#fafafa
        }
        th {
            padding:14px 17px;
            text-align:left;
            color:#888;
            font-size:10px;
            font-weight:700;
            white-space:nowrap
        }
        td {
            padding:14px 17px;
            border-top:1px solid #f1f1f1;
            font-size:11px;
            vertical-align:middle
        }
        tbody tr:hover {
            background:#fdfafa
        }
        .product-info {
            display:flex;
            align-items:center;
            gap:11px;
            min-width:190px
        }
        .product-photo,.product-placeholder {
            width:48px;
            height:48px;
            flex-shrink:0;
            border-radius:8px;
            background:#f5f5f5;
            border:1px solid #eee
        }
        .product-photo {
            object-fit:cover
        }
        .product-placeholder {
            display:grid;
            place-items:center;
            color:#aaa
        }
        .product-placeholder svg {
            width:21px;
            height:21px
        }
        .product-name {
            font-size:11px;
            font-weight:700;
            color:#292929;
            margin-bottom:5px
        }
        .product-code {
            color:#999;
            font-size:10px
        }
        .category-badge {
            display:inline-block;
            background:#f2f2f2;
            color:#666;
            padding:6px 9px;
            border-radius:5px;
            font-size:10px
        }
        .stock-value,.price {
            font-weight:700
        }
        .price {
            white-space:nowrap
        }
        .status {
            display:inline-flex;
            align-items:center;
            gap:5px;
            padding:6px 9px;
            border-radius:20px;
            font-size:10px;
            font-weight:600
        }
        .status-active {
            background:#eaf7ef;
            color:#31965c
        }
        .status-inactive {
            background:#f1f1f1;
            color:#777
        }
        .status-dot {
            width:6px;
            height:6px;
            background:currentColor;
            border-radius:50%
        }
        .action-buttons {
            display:flex;
            align-items:center;
            gap:7px
        }
        .btn-action {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:5px;
            padding:8px 10px;
            border:1px solid #e8e8e8;
            background:#fff;
            border-radius:7px;
            color:#555;
            font-size:10px;
            font-weight:700;
            cursor:pointer;
            white-space:nowrap
        }
        .btn-action:hover {
            background:#fff0f1;
            color:var(--red);
            border-color:#f2cbd0
        }
        .btn-action svg {
            width:14px;
            height:14px
        }
        .btn-detail {
            color:var(--red);
            border-color:#f0d5d8
        }
        .btn-delete {
            color:#b42332;
            border-color:#f0d5d8
        }
        .btn-delete:hover {
            background:#b42332;
            color:#fff;
            border-color:#b42332
        }
        .action-buttons form {
            display:inline-flex
        }
        .empty-state {
            text-align:center;
            padding:55px 20px
        }
        .empty-state-icon {
            width:55px;
            height:55px;
            margin:0 auto 13px;
            display:grid;
            place-items:center;
            border-radius:14px;
            background:var(--red-light);
            color:var(--red)
        }
        .empty-state-icon svg {
            width:25px;
            height:25px
        }
        .empty-state h4 {
            font-size:13px;
            margin-bottom:6px
        }
        .empty-state p {
            color:#999;
            font-size:11px;
            line-height:1.6
        }
        .pagination-area {
            padding:17px 20px;
            border-top:1px solid var(--border)
        }
        .pagination-area nav {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            flex-wrap:wrap
        }
        .pagination-area nav>div:last-child {
            display:flex;
            gap:5px
        }
        .pagination-area a,.pagination-area span[aria-current=page] span,.pagination-area span[aria-disabled=true] span {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:30px;
            height:30px;
            padding:0 9px;
            border:1px solid var(--border);
            border-radius:6px;
            font-size:10px;
            color:#666
        }
        .pagination-area span[aria-current=page] span {
            background:var(--red);
            border-color:var(--red);
            color:#fff
        }
        .pagination-area span[aria-disabled=true] span {
            color:#bbb
        }
        .footer {
            border-top:1px solid #e9e9e9;
            padding-top:18px;
            margin-top:35px;
            color:#999;
            font-size:10px;
            display:flex;
            justify-content:space-between;
            gap:10px
        }
        .sidebar-overlay {
            display:none
        }
        /* MODAL */
        .modal-overlay {
            display:none;
            position:fixed;
            inset:0;
            z-index:200;
            background:rgba(0,0,0,.55);
            padding:22px;
            overflow-y:auto;
            align-items:center;
            justify-content:center
        }
        .modal-overlay.show {
            display:flex
        }
        .modal-box {
            width:100%;
            max-width:760px;
            background:#fff;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,.18);
            animation:modalIn .2s ease
        }
        @keyframes modalIn {
            from {
                opacity:0;
                transform:translateY(12px)
            }
            to {
                opacity:1;
                transform:translateY(0)
            }
        }
        .modal-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:21px 25px;
            border-bottom:1px solid #eee
        }
        .modal-header h3 {
            font-size:17px;
            font-weight:800
        }
        .modal-header p {
            color:#999;
            font-size:11px;
            margin-top:5px
        }
        .modal-close {
            width:35px;
            height:35px;
            border:0;
            background:#f4f4f4;
            border-radius:8px;
            display:grid;
            place-items:center;
            cursor:pointer;
            color:#555
        }
        .modal-close:hover {
            background:#ffe9eb;
            color:var(--red)
        }
        .modal-body {
            padding:23px 25px;
            max-height:70vh;
            overflow-y:auto
        }
        .modal-section-title {
            font-size:13px;
            font-weight:800;
            margin-bottom:15px;
            padding-bottom:10px;
            border-bottom:1px solid #eee
        }
        .modal-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px
        }
        .modal-field {
            margin-bottom:15px
        }
        .modal-field.full {
            grid-column:1/-1
        }
        .modal-field label {
            display:block;
            font-size:11px;
            font-weight:700;
            margin-bottom:7px
        }
        .modal-field input,.modal-field select,.modal-field textarea {
            width:100%;
            padding:11px 12px;
            border:1px solid #e3e3e3;
            border-radius:8px;
            outline:none;
            font-family:inherit;
            font-size:12px;
            background:#fff
        }
        .modal-field input:focus,.modal-field select:focus,.modal-field textarea:focus {
            border-color:var(--red);
            box-shadow:0 0 0 3px #b4233212
        }
        .modal-field textarea {
            resize:vertical;
            min-height:75px
        }
        .modal-photo-row {
            display:flex;
            align-items:center;
            gap:15px
        }
        .modal-photo-preview {
            width:80px;
            height:80px;
            border:1px dashed #ccc;
            border-radius:9px;
            display:grid;
            place-items:center;
            overflow:hidden;
            background:#fafafa;
            color:#aaa;
            flex-shrink:0
        }
        .modal-photo-preview img {
            width:100%;
            height:100%;
            object-fit:cover
        }
        .modal-photo-input {
            flex:1
        }
        .modal-photo-input input {
            font-size:11px
        }
        .variant-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:10px;
            margin:22px 0 12px
        }
        .variant-heading h4 {
            font-size:13px;
            font-weight:800
        }
        .btn-add-variant {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:9px 12px;
            background:#fff0f1;
            color:var(--red);
            border:1px solid #f0d5d8;
            border-radius:7px;
            font-size:10px;
            font-weight:700;
            cursor:pointer
        }
        .btn-add-variant svg {
            width:14px;
            height:14px
        }
        .variant-list {
            display:flex;
            flex-direction:column;
            gap:12px
        }
        .variant-row {
            display:grid;
            grid-template-columns:1.2fr 1fr .7fr .7fr .65fr 34px;
            gap:9px;
            align-items:end;
            padding:13px;
            border:1px solid #eee;
            background:#fafafa;
            border-radius:9px
        }
        .variant-row .modal-field {
            margin:0
        }
        .variant-row label {
            font-size:10px
        }
        .variant-row input {
            min-width:0;
            padding:10px 8px;
            font-size:11px
        }
        .variant-row input[name$="[stok]"] {
    min-width: 90px;
}
        .btn-remove-variant {
            width:32px;
            height:36px;
            display:grid;
            place-items:center;
            border:0;
            background:#fff0f1;
            color:var(--red);
            border-radius:7px;
            cursor:pointer
        }
        .btn-remove-variant svg {
            width:15px;
            height:15px
        }
        .modal-footer {
            display:flex;
            justify-content:flex-end;
            gap:10px;
            padding:17px 25px;
            border-top:1px solid #eee;
            background:#fff
        }
        .btn-modal-cancel,.btn-modal-save {
            padding:11px 17px;
            border-radius:8px;
            font-size:11px;
            font-weight:700;
            cursor:pointer
        }
        .btn-modal-cancel {
            border:1px solid #e5e5e5;
            background:#fff;
            color:#666
        }
        .btn-modal-save {
            border:0;
            background:var(--red);
            color:#fff
        }
        .btn-modal-save:hover {
            background:var(--red-dark)
        }
        .detail-product-info {
            display:flex;
            gap:15px;
            align-items:center;
            margin-bottom:20px
        }
        .detail-product-info img,.detail-product-no-image {
            width:85px;
            height:85px;
            border-radius:10px;
            object-fit:cover;
            background:#f5f5f5;
            flex-shrink:0
        }
        .detail-product-no-image {
            display:grid;
            place-items:center;
            color:#aaa
        }
        .detail-product-info h4 {
            font-size:16px;
            margin-bottom:6px
        }
        .detail-product-info p {
            color:#888;
            font-size:11px;
            line-height:1.7
        }
        .detail-variant-table {
            width:100%;
            min-width:0;
            border-collapse:collapse
        }
        .detail-variant-table th,.detail-variant-table td {
            padding:12px 10px;
            border-bottom:1px solid #eee;
            font-size:11px;
            text-align:left
        }
        .detail-variant-table th {
            color:#888;
            background:#fafafa
        }
        .detail-total-stock {
            margin-top:15px;
            padding:13px;
            background:#fff0f1;
            color:var(--red);
            border-radius:8px;
            font-size:12px;
            font-weight:700
        }
        .form-note {
            font-size:10px;
            color:#999;
            margin-top:6px;
            line-height:1.5
        }
        @media(max-width:1200px) {
            .main {
                padding:27px 23px
            }
            .page-intro {
                align-items:flex-start;
                flex-direction:column
            }
            .page-actions {
                width:100%
            }
            .form-pencarian {
                flex:1
            }
            .input-pencarian {
                width:100%
            }
        }
        @media(max-width:900px) {
            .summary-grid {
                grid-template-columns:repeat(2,minmax(0,1fr))
            }
            .page-actions {
                flex-wrap:wrap
            }
        }
        @media(max-width:700px) {
            .sidebar {
                transform:translateX(-100%);
                width:270px
            }
            .sidebar.show {
                transform:translateX(0)
            }
            .sidebar-overlay.show {
                display:block;
                position:fixed;
                inset:0;
                z-index:90;
                background:rgba(0,0,0,.45)
            }
            .main {
                margin-left:0;
                padding:20px 15px
            }
            .mobile-menu {
                display:grid;
                place-items:center
            }
            .heading h1 {
                font-size:20px
            }
            .heading p {
                font-size:10px
            }
            .profile {
                padding:7px
            }
            .profile-info {
                display:none
            }
            .profile-avatar {
                width:36px;
                height:36px
            }
            .page-intro h2 {
                font-size:17px
            }
            .page-actions {
                flex-direction:column;
                align-items:stretch
            }
            .form-pencarian {
                width:100%
            }
            .btn-primary {
                width:100%
            }
            .summary-card {
                padding:15px
            }
            .summary-number {
                font-size:22px
            }
            .panel-header {
                padding:16px
            }
            .footer {
                flex-direction:column;
                line-height:1.6
            }
        }
        @media(max-width:430px) {
            .summary-grid {
                grid-template-columns:1fr
            }
            .form-pencarian {
                flex-wrap:wrap
            }
            .btn-cari {
                width:100%
            }
        }
        @media(max-width:600px) {
            .modal-overlay {
                padding:10px;
                align-items:flex-start
            }
            .modal-box {
                margin:10px 0
            }
            .modal-header,.modal-body,.modal-footer {
                padding-left:16px;
                padding-right:16px
            }
            .modal-grid {
                grid-template-columns:1fr
            }
            .modal-field.full {
                grid-column:auto
            }
            .variant-row {
                grid-template-columns:1fr 1fr
            }
            .variant-row .modal-field {
                min-width:0
            }
            .btn-remove-variant {
                grid-column:2;
                justify-self:end
            }
            .modal-photo-row {
                align-items:flex-start;
                flex-direction:column
            }
            .modal-footer {
                flex-direction:column-reverse
            }
            .modal-footer button {
                width:100%
            }
        }
            

                .variant-help {
                    margin: 0 0 12px;
                }

                .edit-variant-action {
                    margin-top: 12px;
                }

                .edit-variant-note {
                    margin-top: 9px;
                }

                .detail-description {
                    margin-bottom: 18px;
                    color: #666;
                    font-size: 12px;
                    line-height: 1.7;
                }

                .detail-empty {
                    color: #999;
                    text-align: center;
                }
        </style>
</head>
<body>
   @include('partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="heading">
                <button class="mobile-menu" id="menuButton" aria-label="Buka menu"><i data-lucide="menu"></i></button>
                <div><h1>Data Produk</h1><p>Pengelolaan katalog produk Endeisme.</p></div>
            </div>
            <div class="profile">
                <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}</div>
                <div class="profile-info"><strong>{{ auth()->user()->nama ?? 'Administrator' }}</strong><span>Administrator</span></div>
            </div>
        </header>

        @if(session('success'))
    <div class="alert-success">
        <i data-lucide="check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        <i data-lucide="alert-circle"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        <i data-lucide="alert-circle"></i>
        <div>
            <strong>Data belum dapat disimpan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

        <section class="page-intro">
            <div><h2>Daftar Produk</h2><p>Kelola informasi, harga, kategori, dan varian produk Endeisme.</p></div>
            <div class="page-actions">
                <form action="{{ route('admin.produk.index') }}" method="GET" class="form-pencarian">
                    <div class="input-pencarian">
                        <i data-lucide="search"></i>
                        <input type="text" name="kata_kunci" value="{{ $kataKunci ?? '' }}" placeholder="Cari nama, kode, kategori, varian...">
                        @if(!empty($kataKunci))<a href="{{ route('admin.produk.index') }}" class="hapus-pencarian">Hapus</a>@endif
                    </div>
                    <button type="submit" class="btn-cari">Cari</button>
                </form>
                <button type="button" class="btn-primary" onclick="openModal('modalTambahProduk')"><i data-lucide="plus"></i>Tambah Produk</button>
            </div>
        </section>

        <section class="summary-grid">
            <div class="summary-card"><div class="summary-top"><span>Total Produk</span><div class="summary-icon"><i data-lucide="package"></i></div></div><div class="summary-number">{{ number_format($totalProduk,0,',','.') }}</div><div class="summary-desc">Produk terdaftar dalam sistem</div></div>
            <div class="summary-card"><div class="summary-top"><span>Total Kategori</span><div class="summary-icon"><i data-lucide="tags"></i></div></div><div class="summary-number">{{ number_format($totalKategori,0,',','.') }}</div><div class="summary-desc">Kategori produk tersedia</div></div>
            <div class="summary-card"><div class="summary-top"><span>Total Varian</span><div class="summary-icon"><i data-lucide="layers-3"></i></div></div><div class="summary-number">{{ number_format($totalVarian,0,',','.') }}</div><div class="summary-desc">Varian desain, warna, dan ukuran</div></div>
        </section>

        @if(!empty($kataKunci))
            <p class="search-result">Hasil pencarian untuk: <strong>{{ $kataKunci }}</strong> — {{ $produk->total() }} produk ditemukan.</p>
        @endif

        <section class="product-panel">
            <div class="panel-header"><div><h3>Semua Produk</h3><p>Daftar produk yang tersimpan dalam database.</p></div><span class="total-label">{{ $produk->total() }} Produk</span></div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>PRODUK</th><th>KATEGORI</th><th>HARGA</th><th>VARIAN</th><th>TOTAL STOK</th><th>STATUS</th><th>AKSI</th></tr></thead>
                    <tbody>
                    @forelse($produk as $item)
                        <tr>
                            <td><div class="product-info">
                                @if($item->foto)<img src="{{ asset('storage/'.$item->foto) }}" class="product-photo" alt="{{ $item->nama_produk }}">
                                @else<div class="product-placeholder"><i data-lucide="image"></i></div>@endif
                                <div><div class="product-name">{{ $item->nama_produk }}</div><div class="product-code">{{ $item->kode_produk ?: 'Tanpa kode' }}</div></div>
                            </div></td>
                            <td><span class="category-badge">{{ $item->nama_kategori ?? 'Belum dikategorikan' }}</span></td>
                            <td><span class="price">Rp{{ number_format($item->harga,0,',','.') }}</span></td>
                            <td>{{ $item->total_varian }} varian</td>
                            <td><span class="stock-value">{{ number_format($item->total_stok,0,',','.') }}</span> unit</td>
                            <td>@if($item->status === 'aktif')<span class="status status-active"><span class="status-dot"></span>Aktif</span>@else<span class="status status-inactive"><span class="status-dot"></span>Nonaktif</span>@endif</td>
                            <td><div class="action-buttons">
                                <button type="button" class="btn-action btn-detail" onclick="openModal('detailProduk{{ $item->id_produk }}')"><i data-lucide="eye"></i>Detail</button>
                                <button type="button" class="btn-action" onclick="openModal('editProduk{{ $item->id_produk }}')"><i data-lucide="pencil"></i>Edit</button>
                                <form action="{{ route('admin.produk.destroy', $item->id_produk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($item->nama_produk) }}? Produk yang sudah dipakai dalam transaksi atau pesanan tidak dapat dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete"><i data-lucide="trash-2"></i>Hapus</button>
                                </form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><div class="empty-state-icon"><i data-lucide="package-open"></i></div>
                            @if(!empty($kataKunci))<h4>Produk Tidak Ditemukan</h4><p>Tidak ada produk yang cocok dengan kata kunci "{{ $kataKunci }}".<br>Coba gunakan kata kunci lainnya.</p>
                            @else<h4>Belum Ada Produk</h4><p>Produk yang ditambahkan akan muncul dalam daftar ini.</p>@endif
                        </div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($produk->hasPages())<div class="pagination-area">{{ $produk->links() }}</div>@endif
        </section>

        <footer class="footer"><span>© {{ date('Y') }} Endeisme. All rights reserved.</span><span>Admin Management System</span></footer>
    </main>

    <!-- MODAL TAMBAH PRODUK -->
    <div class="modal-overlay" id="modalTambahProduk" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="judulTambahProduk">
            <div class="modal-header"><div><h3 id="judulTambahProduk">Tambah Produk Baru</h3><p>Isi informasi produk dan tambahkan satu atau beberapa varian.</p></div><button type="button" class="modal-close" onclick="closeModal('modalTambahProduk')" aria-label="Tutup"><i data-lucide="x"></i></button></div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_form_type" value="create">
                <div class="modal-body">
                    <h4 class="modal-section-title">Informasi Produk</h4>
                    <div class="modal-grid">
                        <div class="modal-field"><label for="nama_produk">Nama Produk *</label><input id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required maxlength="255" placeholder="Contoh: Kaos Endeisme"></div>
                        <div class="modal-field"><label for="kode_produk">Kode Produk</label><input id="kode_produk" name="kode_produk" value="{{ old('kode_produk') }}" maxlength="100" placeholder="Contoh: END-001"></div>
                        <div class="modal-field"><label for="id_kategori">Kategori</label><select id="id_kategori" name="id_kategori"><option value="">Pilih kategori</option>@foreach($kategori as $kat)<option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>@endforeach</select></div>
                        <div class="modal-field"><label for="harga">Harga Jual (Rp) *</label><input id="harga" type="number" name="harga" min="0" step="1" value="{{ old('harga') }}" required placeholder="Contoh: 150000"></div>
                        <div class="modal-field"><label for="status">Status Produk *</label><select id="status" name="status" required><option value="aktif" {{ old('status','aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option><option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option></select></div>
                        <div class="modal-field"><label for="foto">Foto Produk</label><div class="modal-photo-row"><div class="modal-photo-preview" id="photoPreview"><i data-lucide="image"></i></div><div class="modal-photo-input"><input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp" onchange="previewFoto(this)"><p class="form-note">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p></div></div></div>
                        <div class="modal-field full"><label for="deskripsi">Deskripsi Produk</label><textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi singkat produk...">{{ old('deskripsi') }}</textarea></div>
                    </div>
                    <div class="variant-heading"><h4>Varian Produk *</h4><button type="button" class="btn-add-variant" onclick="tambahVarian()"><i data-lucide="plus"></i>Tambah Varian</button></div>
                    <p class="form-note variant-help">Setiap varian berisi desain, warna, ukuran, dan jumlah stok.</p>
                    <div class="variant-list" id="variantList">
                        <div class="variant-row">
                            <div class="modal-field">
    <label>SKU Varian *</label>
    <input name="varian[0][code_varian]" required maxlength="100"
           placeholder="Contoh: END-KLM-HIT-M">
</div>
                            <div class="modal-field"><label>Desain *</label><input name="varian[0][desain]" required maxlength="100" placeholder="Contoh: Motif Kelimutu"></div>
                            <div class="modal-field"><label>Warna *</label><input name="varian[0][warna]" required maxlength="100" placeholder="Contoh: Hitam"></div>
                            <div class="modal-field"><label>Ukuran *</label><input name="varian[0][ukuran]" required maxlength="30" placeholder="M"></div>
                            <div class="modal-field"><label>Stok *</label><input name="varian[0][stok]" type="number" min="0" step="1" required value="0"></div>
                            <button type="button" class="btn-remove-variant" onclick="hapusVarian(this)" title="Hapus varian"><i data-lucide="trash-2"></i></button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-modal-cancel" onclick="closeModal('modalTambahProduk')">Batal</button><button type="submit" class="btn-modal-save">Simpan Produk</button></div>
            </form>
        </div>
    </div>

    
<!-- MODAL EDIT SETIAP PRODUK -->
@foreach($produk as $item)
    @php
        $isOldEdit = old('_form_type') === 'edit'
            && (string) old('_produk_id') === (string) $item->id_produk;

        $defaultEditVariants = $item->daftar_varian->map(function ($v) {
            return [
                'id_varian' => $v->id_varian,
                'code_varian' => $v->kode_varian,
                'desain' => $v->desain,
                'warna' => $v->warna,
                'ukuran' => $v->ukuran,
                'stok' => $v->stok,
            ];
        })->all();

        $editVariants = $isOldEdit
            ? old('varian', $defaultEditVariants)
            : $defaultEditVariants;
    @endphp

    <div class="modal-overlay" id="editProduk{{ $item->id_produk }}" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true">

            <div class="modal-header">
                <div>
                    <h3>Edit Produk</h3>
                    <p>Perbarui informasi produk dan varian yang tersedia.</p>
                </div>
                <button type="button" class="modal-close"
                    onclick="closeModal('editProduk{{ $item->id_produk }}')"
                    aria-label="Tutup">
                    <i data-lucide="x"></i>
                </button>
            </div>

            <form action="{{ route('admin.produk.update', $item->id_produk) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="_form_type" value="edit">
                <input type="hidden" name="_produk_id" value="{{ $item->id_produk }}">

                <div class="modal-body">
                    <h4 class="modal-section-title">Informasi Produk</h4>

                    <div class="modal-grid">
                        <div class="modal-field">
                            <label>Nama Produk *</label>
                            <input name="nama_produk"
                                value="{{ $isOldEdit ? old('nama_produk', $item->nama_produk) : $item->nama_produk }}"
                                maxlength="255" required>
                        </div>

                        <div class="modal-field">
                            <label>Kode Produk</label>
                            <input name="kode_produk"
                                value="{{ $isOldEdit ? old('kode_produk', $item->kode_produk) : $item->kode_produk }}"
                                maxlength="100">
                        </div>

                        <div class="modal-field">
                            <label>Kategori</label>
                            @php
                                $selectedKategori = $isOldEdit
                                    ? old('id_kategori', $item->id_kategori)
                                    : $item->id_kategori;
                            @endphp

                            <select name="id_kategori">
                                <option value="">Pilih kategori</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id_kategori }}"
                                        {{ (string) $selectedKategori === (string) $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="modal-field">
                            <label>Harga Jual (Rp) *</label>
                            <input type="number" name="harga" min="0" step="1"
                                value="{{ $isOldEdit ? old('harga', $item->harga) : $item->harga }}"
                                required>
                        </div>

                        <div class="modal-field">
                            <label>Status Produk *</label>
                            @php
                                $selectedStatus = $isOldEdit
                                    ? old('status', $item->status)
                                    : $item->status;
                            @endphp

                            <select name="status" required>
                                <option value="aktif" {{ $selectedStatus === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $selectedStatus === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div class="modal-field">
                            <label>Ganti Foto Produk</label>
                            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                            <p class="form-note">
                                Kosongkan jika foto tidak ingin diganti. Maksimal 2 MB.
                            </p>
                        </div>

                        <div class="modal-field full">
                            <label>Deskripsi Produk</label>
                            <textarea name="deskripsi">{{ $isOldEdit ? old('deskripsi', $item->deskripsi) : $item->deskripsi }}</textarea>
                        </div>
                    </div>

                    <div class="variant-heading">
                        <h4>Varian Produk</h4>
                        <span class="form-note">Edit data varian atau tambahkan varian baru.</span>
                    </div>

                    <div class="variant-list edit-variant-list"
                         id="editVariantList{{ $item->id_produk }}">

                        @foreach($editVariants as $index => $varian)
                            <div class="variant-row">
                                <input type="hidden"
                                    name="varian[{{ $index }}][id_varian]"
                                    value="{{ data_get($varian, 'id_varian') }}">

                                <div class="modal-field">
                                    <label>SKU Varian *</label>
                                    <input name="varian[{{ $index }}][code_varian]"
                                        value="{{ data_get($varian, 'code_varian') }}"
                                        maxlength="100" required>
                                </div>

                                <div class="modal-field">
                                    <label>Desain *</label>
                                    <input name="varian[{{ $index }}][desain]"
                                        value="{{ data_get($varian, 'desain') }}"
                                        maxlength="100" required>
                                </div>

                                <div class="modal-field">
                                    <label>Warna *</label>
                                    <input name="varian[{{ $index }}][warna]"
                                        value="{{ data_get($varian, 'warna') }}"
                                        maxlength="100" required>
                                </div>

                                <div class="modal-field">
                                    <label>Ukuran *</label>
                                    <input name="varian[{{ $index }}][ukuran]"
                                        value="{{ data_get($varian, 'ukuran') }}"
                                        maxlength="30" required>
                                </div>

                                <div class="modal-field">
                                    <label>Stok *</label>
                                    <input name="varian[{{ $index }}][stok]"
                                        type="number" min="0" step="1"
                                        value="{{ data_get($varian, 'stok') }}"
                                        required>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn-add-variant edit-variant-action"
                        onclick="tambahVarianEdit({{ $item->id_produk }})">
                        <i data-lucide="plus"></i> Tambah Varian
                    </button>

                    <p class="form-note edit-variant-note">
                        Varian lama tidak dihapus dari riwayat transaksi.
                        Untuk menjaga riwayat, penghapusan varian lama dilakukan terpisah.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel"
                        onclick="closeModal('editProduk{{ $item->id_produk }}')">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-save">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endforeach

    <!-- MODAL DETAIL SETIAP PRODUK -->
    @foreach($produk as $item)
        <div class="modal-overlay" id="detailProduk{{ $item->id_produk }}" aria-hidden="true">
            <div class="modal-box" role="dialog" aria-modal="true">
                <div class="modal-header"><div><h3>Detail Produk</h3><p>Informasi produk dan daftar variannya.</p></div><button type="button" class="modal-close" onclick="closeModal('detailProduk{{ $item->id_produk }}')" aria-label="Tutup"><i data-lucide="x"></i></button></div>
                <div class="modal-body">
                    <div class="detail-product-info">
                        @if($item->foto)<img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_produk }}">
                        @else<div class="detail-product-no-image"><i data-lucide="image"></i></div>@endif
                        <div><h4>{{ $item->nama_produk }}</h4><p>Kode: {{ $item->kode_produk ?: 'Tidak ada' }}<br>Kategori: {{ $item->nama_kategori ?? 'Belum dikategorikan' }}<br>Harga: Rp{{ number_format($item->harga,0,',','.') }}<br>Status: {{ ucfirst($item->status) }}</p></div>
                    </div>
                    @if($item->deskripsi)<p class="detail-description">{{ $item->deskripsi }}</p>@endif
                    <h4 class="modal-section-title">Daftar Varian</h4>
                    <div class="table-wrapper">
                        <table class="detail-variant-table">
                            <thead><tr><th>DESAIN</th><th>WARNA</th><th>UKURAN</th><th>STOK</th></tr></thead>
                            <tbody>
                            @forelse($item->daftar_varian as $varian)
                                <tr><td>{{ $varian->desain }}</td><td>{{ $varian->warna }}</td><td>{{ $varian->ukuran }}</td><td>{{ number_format($varian->stok,0,',','.') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="detail-empty">Belum ada varian produk.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="detail-total-stock">Total stok: {{ number_format($item->total_stok,0,',','.') }} unit · {{ $item->total_varian }} varian</div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-modal-cancel" onclick="closeModal('detailProduk{{ $item->id_produk }}')">Tutup</button></div>
            </div>
        </div>
    @endforeach

    <script>
        if (window.lucide) lucide.createIcons();

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            if (!document.querySelector('.modal-overlay.show')) document.body.style.overflow = '';
        }
        document.querySelectorAll('.modal-overlay').forEach(function(modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) closeModal(modal.id);
            });
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.show').forEach(function(modal) {
                    closeModal(modal.id);
                });
            }
        });

        let nomorVarian = 1;
        function tambahVarian() {
            const list = document.getElementById('variantList');
            const row = document.createElement('div');
            row.className = 'variant-row';
            row.innerHTML = `
                <div class="modal-field">
    <label>SKU Varian *</label>
    <input name="varian[${nomorVarian}][code_varian]"
           required maxlength="100" placeholder="Kode SKU unik">
</div>
                <div class="modal-field"><label>Desain *</label><input name="varian[${nomorVarian}][desain]" required maxlength="100" placeholder="Contoh: Motif Kelimutu"></div>
                <div class="modal-field"><label>Warna *</label><input name="varian[${nomorVarian}][warna]" required maxlength="100" placeholder="Contoh: Hitam"></div>
                <div class="modal-field"><label>Ukuran *</label><input name="varian[${nomorVarian}][ukuran]" required maxlength="30" placeholder="M"></div>
                <div class="modal-field"><label>Stok *</label><input name="varian[${nomorVarian}][stok]" type="number" min="0" step="1" required value="0"></div>
                <button type="button" class="btn-remove-variant" onclick="hapusVarian(this)" title="Hapus varian"><i data-lucide="trash-2"></i></button>`;
            list.appendChild(row);
            nomorVarian++;
            if (window.lucide) lucide.createIcons();
        }
        function hapusVarian(button) {
            const list = document.getElementById('variantList');
            if (list.querySelectorAll('.variant-row').length <= 1) {
                alert('Minimal harus ada satu varian produk.');
                return;
            }
            button.closest('.variant-row').remove();
        }
        const editVariantCounters = {};
        function tambahVarianEdit(idProduk) {
            const list = document.getElementById('editVariantList' + idProduk);
            if (!list) return;
            editVariantCounters[idProduk] = (editVariantCounters[idProduk] ?? list.querySelectorAll('.variant-row').length) + 1;
            const i = editVariantCounters[idProduk] - 1;
            const row = document.createElement('div');
            row.className = 'variant-row';
            row.innerHTML = `
                <div class="modal-field">
    <label>SKU Varian *</label>
    <input name="varian[${i}][code_varian]"
           required maxlength="100" placeholder="Kode SKU unik">
</div>
                <div class="modal-field"><label>Desain *</label><input name="varian[${i}][desain]" maxlength="100" required placeholder="Nama desain"></div>
                <div class="modal-field"><label>Warna *</label><input name="varian[${i}][warna]" maxlength="100" required placeholder="Warna"></div>
                <div class="modal-field"><label>Ukuran *</label><input name="varian[${i}][ukuran]" maxlength="30" required placeholder="M"></div>
                <div class="modal-field"><label>Stok *</label><input name="varian[${i}][stok]" type="number" min="0" step="1" value="0" required></div>`;
            list.appendChild(row);
            if (window.lucide) lucide.createIcons();
        }

        function previewFoto(input) {
            const preview = document.getElementById('photoPreview');
            const file = input.files && input.files[0];
            if (!file) {
                preview.innerHTML = '<i data-lucide="image"></i>';
                if (window.lucide) lucide.createIcons();
                return;
            }
            if (!file.type.startsWith('image/')) {
                alert('Pilih file gambar yang valid.');
                input.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.innerHTML = '';
                const img = document.createElement('img');
                img.src = event.target.result;
                img.alt = 'Pratinjau foto produk';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuButton = document.getElementById('menuButton');
        function openSidebar() { sidebar.classList.add('show'); overlay.classList.add('show'); }
        function closeSidebar() { sidebar.classList.remove('show'); overlay.classList.remove('show'); }
        if (menuButton) menuButton.addEventListener('click', openSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);
        window.addEventListener('resize', function() { if (window.innerWidth > 700) closeSidebar(); });
    
        @if ($errors->any() && old('_form_type') === 'edit' && old('_produk_id'))
    document.addEventListener('DOMContentLoaded', function () {
        openModal(@json('editProduk' . old('_produk_id')));
    });
@endif

    </script>

</body>
</html>
