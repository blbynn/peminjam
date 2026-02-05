<!-- Modal -->
<div class="modal fade" id="staticBackdrop{{ $item->id_pengembalian }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fs-5" id="staticBackdropLabel">Hapus {{ $title }}?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>

      </div>
      <div class="modal-body text-left">
        <div class="row">
            <div class="col-6">
                Pengguna  
            </div>
            <div class="col-6">
                :
                <strong>{{ $item->peminjaman->pengguna->nama ?? '-' }}</strong>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Alat  
            </div>
            <div class="col-6">
                :
                <span class="badge badge-primary">{{ $item->peminjaman->alat->nama_alat ?? '-' }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Tanggal Pengembalian  
            </div>
            <div class="col-6">
                :
                <span class="badge badge-info">{{ date('d-m-Y', strtotime($item->tanggal_pengembalian)) }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Kondisi Pengembalian  
            </div>
            <div class="col-6">
                :
                <strong>{{ $item->kondisi_pengembalian }}</strong>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <form action="{{ route('pengembalianDestroy', $item->id_pengembalian) }}" method="post">
        @csrf
        @method('delete')
        <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
