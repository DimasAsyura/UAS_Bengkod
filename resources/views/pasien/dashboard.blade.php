@include('layout.header', ['title' => 'Dashboard Pasien'])
@include('layout.sidebar_pasien')

  <div class="content-header">
    <h1 class="poli-page-title">Dashboard Pasien</h1>
  </div>

  <section class="content">
    <div class="row">
      <!-- Jumlah Riwayat Periksa -->
      <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalRiwayat }}</h3>
            <p>Jumlah Riwayat Periksa</p>
          </div>
          <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg></div>
          <a href="{{ route('periksaPasien') }}" class="small-box-footer">Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></a>
        </div>
      </div>

      <!-- Dokter Unik -->
      <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $dokterUnik }}</h3>
            <p>Dokter yang Pernah Dikunjungi</p>
          </div>
          <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 9v3m0 0v3m0-3h3m-3 0h-3" /></svg></div>
          <a href="{{ route('periksaPasien') }}" class="small-box-footer">Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></a>
        </div>
      </div>
    </div>
  </section>

@include('layout.footer')