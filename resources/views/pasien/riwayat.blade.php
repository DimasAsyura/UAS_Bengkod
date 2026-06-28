@include('layout.header', ['title' => 'Riwayat Periksa'])
@include('layout.sidebar_pasien')

  <div class="content-header">
    <h1 class="poli-page-title">Riwayat Periksa</h1>
  </div>

  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-medical-alt mr-2" style="color:#3b5bdb;"></i>Riwayat Periksa</h3>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover m-0">
            <thead>
              <tr>
                <th>No.</th>
                <th>Poli</th>
                <th>Dokter</th>
                <th>Hari</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Antrian</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($periksa as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->jadwal->dokter->poli->nama ?? '-' }}</td>
                  <td>{{ $item->jadwal->dokter->user->nama ?? '-' }}</td>
                  <td>{{ $item->jadwal->hari ?? '-' }}</td>
                  <td>{{ $item->jadwal->jam_mulai ?? '-' }}</td>
                  <td>{{ $item->jadwal->jam_selesai ?? '-' }}</td>
                  <td>{{ $item->nomor_antrian }}</td>
                  <td>
                    @if ($item->status == 'selesai')
                      <span class="badge badge-success">Selesai</span>
                    @else
                      <span class="badge badge-danger">Belum diperiksa</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('periksa.detail', $item->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Lihat</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted py-4">Tidak ada data riwayat periksa</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

@include('layout.footer')
