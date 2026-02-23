<nav class="sidebar sidebar-offcanvas" id="sidebar">
<ul class="nav">

<li class="nav-item nav-profile">
<a href="#" class="nav-link">
<div class="nav-profile-image">
<img src="{{ asset('assets/images/faces/face1.jpg') }}">
</div>
<div class="nav-profile-text d-flex flex-column">
<span class="font-weight-bold mb-2">
    {{ Auth::check() ? Auth::user()->name : 'Guest' }}
</span>
<span class="text-secondary text-small">Admin</span>
</div>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('dashboard') }}">
<span class="menu-title">Dashboard</span>
<i class="mdi mdi-home menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('kategori.index') }}">
<span class="menu-title">Kategori</span>
<i class="mdi mdi-table-large menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('buku.index') }}">
<span class="menu-title">Buku</span>
<i class="mdi mdi-book menu-icon"></i>
</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/sertifikat">
        <span class="menu-title">Lihat Sertifikat</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/sertifikat/download">
        <span class="menu-title">Download Sertifikat</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/surat">
        <span class="menu-title">Lihat Surat</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/surat/download">
        <span class="menu-title">Download Surat</span>
    </a>
</li>

</ul>
</nav>