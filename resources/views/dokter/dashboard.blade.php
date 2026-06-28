@include('layout.header', ['title' => 'Dashboard Dokter'])
@include('layout.sidebar_dokter')

  <div class="content-header">
    <h1 class="poli-page-title">Dashboard Dokter</h1>
  </div>

  <section class="content">
    <div class="row">
      <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalSelesai }}</h3>
            <p>Pasien Sudah Diperiksa</p>
          </div>
          <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 15.75l2.25 2.25 4.5-4.5" /></svg></div>
          <a href="{{ route('periksaDokter') }}" class="small-box-footer">Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $totalBelum }}</h3>
            <p>Pasien Belum Diperiksa</p>
          </div>
          <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
          <a href="{{ route('periksaDokter') }}" class="small-box-footer">Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>1</h3>
            <p>Jadwal Aktif</p>
          </div>
          <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5M10.5 15.75l3 3 5.25-5.25" /></svg></div>
          <a href="{{ route('jadwal.index') }}" class="small-box-footer">Lihat Jadwal <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></a>
        </div>
      </div>
    </div>
  </section>

@include('layout.footer')