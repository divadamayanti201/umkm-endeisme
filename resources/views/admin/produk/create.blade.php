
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
            margin-bottom: 22px;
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
            padding: 13px 14px;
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
            padding: 20px;
            text-align: center;
        }

        .photo-preview {
            width: 100%;
            height: 220px;
            background: #f7f7f7;
            border-radius: 10px;
            display: grid;
            place-items: center;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .photo-preview i {
            color: #aaa;
            width: 45px;
            height: 45px;
        }

        .upload-label {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #fff0f0;
            color: #b51f32;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .upload-label:hover {
            background: #ffe1e1;
        }

        .photo-box input {
            display: none;
        }

        .photo-box p {
            font-size: 12px;
            color: #999;
            margin-top: 12px;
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
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->nama }}</strong>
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
        <p>Lengkapi informasi produk yang ingin ditambahkan.</p>
    </div>

    <div class="form-card">

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}"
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
                               placeholder="Contoh: PRD003">
                        <small>Kode produk harus berbeda dari produk lainnya.</small>
                        @error('kode_produk')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kategori Produk</label>
                        <select name="id_kategori">
                            <option value="">Pilih Kategori</option>

                            @foreach($kategori as $item)
                                <option value="{{ $item->id_kategori }}"
                                    {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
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
                        <label>Harga Produk <span class="required">*</span></label>
                        <input type="number"
                               name="harga"
                               value="{{ old('harga') }}"
                               placeholder="Contoh: 120000"
                               min="0"
                               step="0.01"
                               required>
                        <small>Masukkan harga dalam Rupiah tanpa tanda titik atau Rp.</small>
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
                </div>

                <div class="photo-column">
                    <h3 class="section-title">Foto Produk</h3>

                    <div class="photo-box">

                        <div class="photo-preview" id="preview">
                            <i data-lucide="image"></i>
                        </div>

                        <label for="foto" class="upload-label">
                            <i data-lucide="upload" style="width:15px; vertical-align:middle;"></i>
                            Pilih Foto
                        </label>

                        <input type="file"
                               id="foto"
                               name="foto"
                               accept="image/jpeg,image/png,image/webp">

                        <p>Format JPG, PNG, WEBP. Maksimal 2 MB.</p>

                        @error('foto')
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

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('preview');

    inputFoto.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview Foto Produk">
                `;
            };

            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>
