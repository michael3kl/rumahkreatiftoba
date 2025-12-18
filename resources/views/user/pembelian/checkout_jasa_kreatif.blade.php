@extends('user/toko/layout/main')

@section('title', 'Rumah Kreatif Toba - Toko')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Toko</li>
@endsection

<style>
    .fileUpload {
        position: relative;
        overflow: hidden;
        padding-bottom: 5px;
    }
    
    input.upload {
        position: absolute;
        top: 0;
        right: 0;
        margin: 0;
        padding: 0;
        font-size: 20px;
        cursor: pointer;
        opacity: 0;
        width:200%;
    }
    
</style>

@section('container')
<div class="tab-pane fade show active" id="tab-toko" role="tabpanel" aria-labelledby="tab-toko-link">
    <form action="../PostTambahProduk/{{$kategori_produk_id}}" id="formProduct" method="post" enctype="multipart/form-data">
    @csrf
        <label>Nama *</label>
        <input type="text" name="name" class="form-control" required>
        
        <label>Alamat *</label>
        <input type="text" name="alamat" class="form-control" required>
        
        <label>No Telepon *</label>
        <input type="number" name="nomor" class="form-control" required>
        
        <label>Tanggal Mulai *</label>
        <input type="date" name="start_date" class="form-control" required>

        <label>Tanggal Selesai *</label>
        <input type="date" name="end_date" class="form-control" required>

        <label>Catatan</label>
        <input type="text" name="notes" class="form-control" required>

        <button type="submit" class="btn btn-primary btn-round">
            <span>Pesan</span>
        </button>
    </form>
    </script>
</div><!-- .End .tab-pane -->

@endsection

