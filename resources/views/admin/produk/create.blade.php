<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Endeisme</title>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f7f7f8;
            color: #292929;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .profile {
            background: white;
            padding: 15px 20px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 13px;
            border: 1px solid #eee;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #fff0f0;
            color: #b51f32;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .profile small {
            display: block;
            color: #888;
            margin-top: 5px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #777;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .back:hover {
            color: #b51f32;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h2 {
            font-size: 22px;
            margin-bottom: 7px;
        }

        .page-title p {
            font-size: 14px;
            color: #888;
        }

        .form-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 30px;
        }

        .section-title {
            font-size: 16px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required {
            color: #b91c1c;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e3e3e3;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
            color: #333;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #b51f32;
            box-shadow: 0 0 0 3px #b51f3215;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: #999;
            font-size: 12px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .photo-box {
            border: 1px dashed #ccc;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            margin-bottom: 18px;
        }

        .photo-label-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #292929;
        }

        .photo-preview {
            width: 100%;
            height: 170px;
            background: #f7f7f7;
            border-radius: 10px;
            display: grid;
            place-items: center;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .photo-preview i {
            color: #aaa;
            width: 38px;
            height: 38px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }

        .gallery-grid img {
            width: 100%;
            height: 76px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .upload-label {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            background: #fff0f0;
            color: #b51f32;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .upload-label:hover {
            background: #ffe1e1;
        }

        .photo-box input[type="file"] {
            display: none;
        }

        .photo-box p {
            font-size: 11px;
            color: #999;
            margin-top: 10px;
        }

        .variant-box {
            border-top: 1px solid #eee;
            margin-top: 24px;
            padding-top: 22px;
        }

        .variant-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-add-group {
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid #b51f32;
            background: #fff0f0;
            color: #b51f32;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-add-group:hover {
            background: #ffe1e1;
        }

        .color-group {
            background: #fafafa;
            border: 1px solid #e6e6e6;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .color-group-top {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 10px;
            align-items: end;
            padding-bottom: 14px;
            border-bottom: 1px dashed #e0e0e0;
            margin-bottom: 14px;
        }

        .field-col label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .field-col input,
        .field-col select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
            color: #292929;
        }

        .size-rows-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            gap: 8px;
        }

        .size-rows-header span {
            font-size: 12px;
            font-weight: 700;
            color: #555;
        }

        .btn-add-size {
            padding: 7px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #292929;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-add-size:hover {
            border-color: #b51f32;
            color: #b51f32;
        }

        .size-row {
            display: grid;
            grid-template-columns: 1fr 160px auto;
            gap: 10px;
            align-items: end;
            background: #fff;
            border: 1px solid #ececec;
            border-radius: 9px;
            padding: 10px;
            margin-bottom: 8px;
        }

        .size-col label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #666;
            margin-bottom: 4px;
        }

        .size-row select,
        .size-row input {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }

        .btn-remove {
            padding: 8px 11px;
            border-radius: 8px;
            border: 1px solid #fecaca;
            background: #fff5f5;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #eee;
            padding-top: 22px;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 9px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #f1f1f1;
            color: #555;
        }

        .btn-save {
            background: #b51f32;
            color: white;
        }

        .btn-save:hover {
            background: #941729;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .photo-column {
                grid-row: 1;
            }
        }

        @media(max-width: 700px) {
            .color-group-top,
            .size-row {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            .header {
                align-items: flex-start;
            }

            .profile {
                display: none;
            }

            .form-card {
                padding: 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="main">

    <div class="header">
        <div>
            <h1>Tambah Produk</h1>
            <p>Tambahkan produk baru ke katalog Endeisme.</p>
        </div>

        <div class="profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->nama ?? auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Administrator</small>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.produk.index') }}" class="back">
        <i data-lucide="arrow-left"></i>
        Kembali ke Data Produk
    </a>

    <div class="page-title">
        <h2>Informasi Produk Baru</h2>
        <p>Satu produk bisa memiliki banyak foto, banyak warna, serta pilihan ukuran dan stok tiap varian.</p>
    </div>

    <div class="form-card">

        @if(session('popup_error') || $errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @if(session('popup_error'))
                        <li>{{ session('popup_error') }}</li>
                    @endif
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-produk-baru"
              action="{{ route('admin.produk.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div>
                    <h3 class="section-title">Informasi Produk</h3>

                    <div class="form-group">
                        <label>Nama Produk <span class="required">*</span></label>
                        <input type="text"
                               name="nama_produk"
                               value="{{ old('nama_produk') }}"
                               placeholder="Contoh: Kaos Endeisme"
                               required>
                        @error('nama_produk')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kode Produk</label>
                        <input type="text"
                               name="kode_produk"
                               value="{{ old('kode_produk') }}"
                               placeholder="Contoh: PRD007">
                        <small>Kode produk harus berbeda dari produk lainnya.</small>
                        @error('kode_produk')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kategori Produk <span class="required">*</span></label>
                        <select name="id_kategori" required>
                            <option value="">Pilih Kategori</option>

                            @foreach($kategori as $item)
                                @php
                                    $katId = $item->id ?? $item->id_kategori;
                                    $katNama = $item->name ?? $item->nama_kategori;
                                @endphp
                                <option value="{{ $katId }}"
                                    {{ old('id_kategori') == $katId ? 'selected' : '' }}>
                                    {{ $katNama }}
                                </option>
                            @endforeach
                        </select>

                        @if($kategori->isEmpty())
                            <small>Belum ada kategori. Tambahkan kategori terlebih dahulu.</small>
                        @endif

                        @error('id_kategori')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Harga Produk (Rp) <span class="required">*</span></label>
                        <input type="number"
                               name="harga"
                               value="{{ old('harga') }}"
                               placeholder="Contoh: 85000"
                               min="0"
                               step="1"
                               required>
                        <small>Harga berlaku untuk produk ini.</small>
                        @error('harga')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Produk</label>
                        <textarea name="deskripsi"
                                  placeholder="Tuliskan informasi tentang produk...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Status Produk <span class="required">*</span></label>
                        <select name="status" required>
                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="variant-box">
                        <div class="variant-header">
                            <div>
                                <h3 class="section-title" style="margin-bottom: 2px;">Warna & Ukuran Produk <span class="required">*</span></h3>
                                <small style="color:#888;">Isi warna sekali per blok, lalu klik <strong>+ Tambah Ukuran</strong> untuk ukuran lain.</small>
                            </div>
                            <button type="button" id="btn-tambah-warna" class="btn-add-group">+ Tambah Warna</button>
                        </div>

                        @php
                            $ukuranList = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'All Size'];
                            $oldVarian = old('varian', [
                                ['desain' => '', 'warna' => '', 'ukuran' => 'M', 'stok' => 0],
                            ]);

                            $groupedVariants = [];
                            foreach ($oldVarian as $v) {
                                $key = trim((string) ($v['desain'] ?? '')) . '||' . trim((string) ($v['warna'] ?? ''));
                                if (!isset($groupedVariants[$key])) {
                                    $groupedVariants[$key] = [
                                        'desain' => $v['desain'] ?? '',
                                        'warna' => $v['warna'] ?? '',
                                        'items' => [],
                                    ];
                                }
                                $groupedVariants[$key]['items'][] = [
                                    'ukuran' => $v['ukuran'] ?? '',
                                    'stok' => $v['stok'] ?? 0,
                                ];
                            }
                            $groupedVariants = array_values($groupedVariants);
                        @endphp

                        <div id="daftar-grup-warna">
                            @foreach($groupedVariants as $group)
                                <div class="color-group">
                                    <div class="color-group-top">
                                        <div class="field-col">
                                            <label>Motif / Desain</label>
                                            <input type="text"
                                                   class="input-desain"
                                                   value="{{ $group['desain'] }}"
                                                   placeholder="Contoh: Motif Ragi">
                                        </div>
                                        <div class="field-col">
                                            <label>Warna <span class="required">*</span></label>
                                            <input type="text"
                                                   class="input-warna"
                                                   value="{{ $group['warna'] }}"
                                                   placeholder="Contoh: Hitam"
                                                   required>
                                        </div>
                                        <div>
                                            <button type="button" class="btn-remove" onclick="hapusGrupWarna(this)">Hapus Warna</button>
                                        </div>
                                    </div>

                                    <div class="size-rows-header">
                                        <span>Ukuran (Dropdown) & Stok</span>
                                        <button type="button" class="btn-add-size" onclick="tambahBarisUkuran(this)">+ Tambah Ukuran</button>
                                    </div>

                                    <div class="daftar-ukuran">
                                        @foreach($group['items'] as $item)
                                            <div class="size-row">
                                                <div class="size-col">
                                                    <label>Ukuran <span class="required">*</span></label>
                                                    <select class="select-ukuran" required>
                                                        <option value="">-- Pilih Ukuran --</option>
                                                        @foreach($ukuranList as $uk)
                                                            <option value="{{ $uk }}" {{ ($item['ukuran'] ?? '') == $uk ? 'selected' : '' }}>
                                                                {{ $uk }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="size-col">
                                                    <label>Stok <span class="required">*</span></label>
                                                    <input type="number"
                                                           class="input-stok"
                                                           value="{{ $item['stok'] ?? 0 }}"
                                                           placeholder="0"
                                                           min="0"
                                                           step="1"
                                                           required>
                                                </div>
                                                <button type="button" class="btn-remove" onclick="hapusBarisUkuran(this)">Hapus</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="varian-hidden-inputs"></div>
                    </div>
                </div>

                <div class="photo-column">
                    <h3 class="section-title">Foto Produk</h3>

                    <div class="photo-box">
                        <div class="photo-label-title">Galeri Banyak Foto (6+ Foto)</div>
                        <div class="gallery-grid" id="preview-galeri"></div>

                        <label for="images" class="upload-label">
                            <i data-lucide="images" style="width:14px; vertical-align:middle;"></i>
                            Pilih Banyak Foto
                        </label>

                        <input type="file"
                               id="images"
                               name="images[]"
                               accept="image/jpeg,image/png,image/webp"
                               multiple>

                        <p>Bisa pilih 6 foto atau lebih sekaligus. JPG, PNG, WEBP.</p>

                        @error('images')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        @error('images.*')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="photo-box">
                        <div class="photo-label-title">Foto Tampak Depan (Opsional)</div>
                        <div class="photo-preview" id="preview-depan">
                            <i data-lucide="image"></i>
                        </div>

                        <label for="foto" class="upload-label">
                            <i data-lucide="upload" style="width:14px; vertical-align:middle;"></i>
                            Pilih Foto Depan
                        </label>

                        <input type="file"
                               id="foto"
                               name="foto"
                               accept="image/jpeg,image/png,image/webp">

                        <p>JPG, PNG, WEBP. Maksimal 4 MB.</p>

                        @error('foto')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="photo-box">
                        <div class="photo-label-title">Foto Tampak Belakang (Opsional)</div>
                        <div class="photo-preview" id="preview-belakang">
                            <i data-lucide="image"></i>
                        </div>

                        <label for="foto_belakang" class="upload-label">
                            <i data-lucide="upload" style="width:14px; vertical-align:middle;"></i>
                            Pilih Foto Belakang
                        </label>

                        <input type="file"
                               id="foto_belakang"
                               name="foto_belakang"
                               accept="image/jpeg,image/png,image/webp">

                        <p>JPG, PNG, WEBP. Maksimal 4 MB.</p>

                        @error('foto_belakang')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('admin.produk.index') }}"
                   class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    <i data-lucide="save" style="width:17px;"></i>
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>

</div>

<script>
    lucide.createIcons();

    function bindPreview(inputId, previewId, altText) {
        const inputEl = document.getElementById(inputId);
        const previewEl = document.getElementById(previewId);
        if (!inputEl || !previewEl) return;

        inputEl.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewEl.innerHTML = `<img src="${e.target.result}" alt="${altText}">`;
            };
            reader.readAsDataURL(file);
        });
    }

    bindPreview('foto', 'preview-depan', 'Preview Foto Depan');
    bindPreview('foto_belakang', 'preview-belakang', 'Preview Foto Belakang');

    const imagesInput = document.getElementById('images');
    const galleryPreview = document.getElementById('preview-galeri');
    if (imagesInput && galleryPreview) {
        imagesInput.addEventListener('change', function (event) {
            galleryPreview.innerHTML = '';
            Array.from(event.target.files).forEach((file) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Preview Galeri Produk';
                    galleryPreview.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    const daftarGrupWarna = document.getElementById('daftar-grup-warna');
    const btnTambahWarna = document.getElementById('btn-tambah-warna');
    const hiddenContainer = document.getElementById('varian-hidden-inputs');
    const formEl = document.getElementById('form-produk-baru');

    if (btnTambahWarna && daftarGrupWarna) {
        btnTambahWarna.addEventListener('click', function () {
            const firstGroup = daftarGrupWarna.querySelector('.color-group');
            const clone = firstGroup.cloneNode(true);

            clone.querySelector('.input-desain').value = '';
            clone.querySelector('.input-warna').value = '';

            const sizeContainer = clone.querySelector('.daftar-ukuran');
            const sizeRows = sizeContainer.querySelectorAll('.size-row');
            sizeRows.forEach((row, idx) => {
                if (idx > 0) {
                    row.remove();
                } else {
                    row.querySelector('.select-ukuran').selectedIndex = 0;
                    row.querySelector('.input-stok').value = '0';
                }
            });

            daftarGrupWarna.appendChild(clone);
        });
    }

    function hapusGrupWarna(btn) {
        const groups = daftarGrupWarna.querySelectorAll('.color-group');
        if (groups.length <= 1) return;
        btn.closest('.color-group').remove();
    }

    function tambahBarisUkuran(btn) {
        const group = btn.closest('.color-group');
        const sizeContainer = group.querySelector('.daftar-ukuran');
        const lastRow = sizeContainer.querySelector('.size-row:last-child');
        const clone = lastRow.cloneNode(true);

        clone.querySelector('.select-ukuran').selectedIndex = 0;
        clone.querySelector('.input-stok').value = '0';

        sizeContainer.appendChild(clone);
    }

    function hapusBarisUkuran(btn) {
        const sizeContainer = btn.closest('.daftar-ukuran');
        const rows = sizeContainer.querySelectorAll('.size-row');
        if (rows.length <= 1) return;
        btn.closest('.size-row').remove();
    }

    function sinkronkanInputVarian() {
        if (!hiddenContainer || !daftarGrupWarna) return;
        hiddenContainer.innerHTML = '';

        let index = 0;
        daftarGrupWarna.querySelectorAll('.color-group').forEach((group) => {
            const desain = group.querySelector('.input-desain')?.value ?? '';
            const warna = group.querySelector('.input-warna')?.value ?? '';

            group.querySelectorAll('.size-row').forEach((row) => {
                const ukuran = row.querySelector('.select-ukuran')?.value ?? '';
                const stok = row.querySelector('.input-stok')?.value ?? '0';

                const fields = {
                    desain,
                    warna,
                    ukuran,
                    stok,
                };

                Object.entries(fields).forEach(([key, val]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `varian[${index}][${key}]`;
                    input.value = val;
                    hiddenContainer.appendChild(input);
                });

                index++;
            });
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', function () {
            sinkronkanInputVarian();
        }, true);
    }
</script>

</body>
</html>
