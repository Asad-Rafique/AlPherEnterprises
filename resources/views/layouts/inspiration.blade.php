<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Manage Inspiration') — Admin — Legacy Leather</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1B2035'},gold:{DEFAULT:'#C9A227',light:'#E0B84A'}}}}}</script>
<style>
body{background:#F7F6F2;font-family:'Inter',system-ui,sans-serif}
.sidebar-link{display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:8px;color:rgba(255,255,255,.6);font-size:13.5px;font-weight:500;text-decoration:none;transition:all .15s}
.sidebar-link:hover,.sidebar-link.active{background:rgba(201,162,39,.15);color:#E0B84A}
.btn-gold{background:linear-gradient(135deg,#C9A227,#E0B84A);color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;padding:9px 18px;font-size:13px}
.btn-gold:hover{filter:brightness(1.08)}
.btn-outline{border:1px solid #d1d5db;color:#374151;border-radius:8px;padding:8px 16px;font-size:13px;text-decoration:none}
.btn-danger{background:#ef4444;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:13px;cursor:pointer}
table th{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;text-align:left;padding:10px 14px;border-bottom:1px solid #e5e7eb}
table td{padding:12px 14px;font-size:13.5px;border-bottom:1px solid #f0f0f0;vertical-align:middle}
.form-input{width:100%;border:1px solid #d1d5db;border-radius:8px;padding:9px 12px;font-size:14px}
.form-input:focus{outline:none;border-color:#C9A227;box-shadow:0 0 0 3px rgba(201,162,39,.15)}
.form-label{font-size:12.5px;font-weight:600;color:#374151;margin-bottom:6px;display:block}
</style>
</head>
<body class="flex min-h-screen">

<!-- SIDEBAR -->
<aside class="w-60 bg-navy shrink-0 py-6 hidden md:block">
  <div class="px-5 mb-8">
    <span class="text-white font-extrabold text-sm">LEGACY LEATHER</span><br/>
    <span class="text-gold text-[11px] font-bold tracking-wider">ADMIN PANEL</span>
  </div>
  <nav class="flex flex-col gap-1 px-3">
    <p class="text-white/30 text-[10px] uppercase tracking-widest px-3 mb-1 mt-2">Inspiration Module</p>
    <a href="{{ route('admin.inspiration-stories.index') }}" class="sidebar-link {{ request()->routeIs('admin.inspiration-stories.*') ? 'active' : '' }}">Story Management</a>
    <a href="{{ route('admin.journey-timelines.index') }}" class="sidebar-link {{ request()->routeIs('admin.journey-timelines.*') ? 'active' : '' }}">Timeline Management</a>
    <a href="{{ route('admin.craft-processes.index') }}" class="sidebar-link {{ request()->routeIs('admin.craft-processes.*') ? 'active' : '' }}">Craft Process Management</a>
    <a href="{{ route('admin.inspiration-categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.inspiration-categories.*') ? 'active' : '' }}">Category Management</a>
    <a href="{{ route('admin.inspiration-gallery.index') }}" class="sidebar-link {{ request()->routeIs('admin.inspiration-gallery.*') ? 'active' : '' }}">Gallery Management</a>
    <a href="{{ route('inspiration') }}" target="_blank" class="sidebar-link mt-4">↗ View Live Page</a>
  </nav>
</aside>

<!-- MAIN -->
<main class="flex-1 p-6 md:p-10">
  @if(session('success'))
  <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
  @endif
  @if($errors->any())
  <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-6">
    <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
  @endif
  @yield('content')
</main>

</body>
</html>
