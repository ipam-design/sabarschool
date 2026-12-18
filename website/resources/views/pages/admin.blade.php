@extends('layouts.admin')

@section('title', 'Dashboard')
@section('admin-title', 'Dashboard')

@section('content')
  <div class="admin-dashboard-page">
    <div class="admin-dashboard-heading"><div><h2>Dashboard</h2><p>Beranda / Dashboard</p></div></div>

    <div class="admin-dashboard-stats">
      <article><span class="admin-dashboard-icon">×</span><div><p>Total Pengunjung<br>Website</p><strong>12.450</strong><small>[ +12% bln ini ]</small></div></article>
      <article><span class="admin-dashboard-icon">×</span><div><p>Total Berita Terbit</p><strong>142</strong><small>Postingan aktif</small></div></article>
      <article><span class="admin-dashboard-icon">×</span><div><p>Akun PPDB Terdaftar</p><strong>386</strong><small>[ 24 baru hari ini ]</small></div></article>
      <article><span class="admin-dashboard-icon">×</span><div><p>Status Verifikasi<br>Berkas PPDB</p><strong>298 / 386</strong><small>Terverifikasi (77%)</small></div></article>
    </div>

    <div class="admin-dashboard-charts">
      <section class="admin-dashboard-panel"><h3>Grafik Jumlah Pengunjung Website (Bulanan)</h3><p>Pengunjung per Bulan</p><canvas id="visitor-chart" height="150" aria-label="Grafik jumlah pengunjung bulanan"></canvas></section>
      <section class="admin-dashboard-panel"><h3>Statistik Pembuatan Akun PPDB</h3><canvas id="account-chart" height="180" aria-label="Grafik pembuatan akun PPDB"></canvas></section>
    </div>

    <div class="admin-dashboard-bottom">
      <section class="admin-dashboard-panel"><h3>Jumlah Postingan Berita &amp; Konten</h3><div class="dashboard-bars"><div><span>Pengumuman</span><b style="--bar:100%">598</b></div><div><span>Kegiatan Sekolah</span><b style="--bar:64%">380</b></div><div><span>Prestasi</span><b style="--bar:30%">180</b></div><div><span>Artikel &amp; Opini</span><b style="--bar:17%">100</b></div><div><span>Lainnya</span><b style="--bar:11%">64</b></div></div></section>
      <section class="admin-dashboard-panel"><h3>Ringkasan Status Berkas Pendaftar PPDB</h3><div class="dashboard-status"><div><span>Terverifikasi:</span><b>298 (77%)</b><i style="--bar:77%"></i></div><div><span>Menunggu Review:</span><b>64 (16%)</b><i style="--bar:16%"></i></div><div><span>Perlu Revisi:</span><b>24 (7%)</b><i style="--bar:7%"></i></div></div><a class="dashboard-see-all" href="{{ route('admin.applicants') }}">[ Lihat Semua Pendaftar ]</a></section>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  document.querySelector('[data-admin-menu]')?.addEventListener('click',()=>document.querySelector('.admin-sidebar')?.classList.toggle('is-open'));
  const months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
  function drawLine(canvasId, values) { const c=document.getElementById(canvasId),x=c.getContext('2d'),d=devicePixelRatio||1,w=c.clientWidth,h=c.height;c.width=w*d;c.height=h*d;x.scale(d,d);const pad=28, max=Math.max(...values)*1.15, step=(w-pad*2)/(values.length-1);x.strokeStyle='#cfd5dd';x.setLineDash([3,3]);for(let i=0;i<4;i++){let y=pad+(h-pad*1.5)*i/3;x.beginPath();x.moveTo(pad,y);x.lineTo(w-pad,y);x.stroke()}x.setLineDash([]);x.strokeStyle='#718092';x.lineWidth=2;x.beginPath();values.forEach((v,i)=>{let px=pad+i*step,py=pad+(h-pad*1.5)*(1-v/max);i?x.lineTo(px,py):x.moveTo(px,py)});x.stroke();x.fillStyle='#718092';values.forEach((v,i)=>{let px=pad+i*step,py=pad+(h-pad*1.5)*(1-v/max);x.beginPath();x.arc(px,py,4,0,Math.PI*2);x.fill();x.fillStyle='#4b5563';x.font='11px Arial';x.textAlign='center';x.fillText(months[i],px,h-4);x.fillStyle='#718092'});}
  function drawBars(canvasId, values) { const c=document.getElementById(canvasId),x=c.getContext('2d'),d=devicePixelRatio||1,w=c.clientWidth,h=c.height;c.width=w*d;c.height=h*d;x.scale(d,d);const max=Math.max(...values), bw=(w-30)/values.length-10;values.forEach((v,i)=>{let bh=(h-35)*v/max,px=16+i*(bw+10),py=h-22-bh;x.fillStyle='#dbe1e8';x.strokeStyle='#8d9aaa';x.fillRect(px,py,bw,bh);x.strokeRect(px,py,bw,bh);x.fillStyle='#4b5563';x.font='11px Arial';x.textAlign='center';x.fillText(months[i],px+bw/2,h-5)});}
  drawLine('visitor-chart',[450,760,580,980,1190,820,690,1300,1180,920,1280,1800]); drawBars('account-chart',[160,245,140,255,210,170,260,145,225,290,265,360]); window.addEventListener('resize',()=>{drawLine('visitor-chart',[450,760,580,980,1190,820,690,1300,1180,920,1280,1800]);drawBars('account-chart',[160,245,140,255,210,170,260,145,225,290,265,360])});
})();
</script>
@endpush
