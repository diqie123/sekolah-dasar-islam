<nav class="grid gap-1 text-sm font-semibold">
    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.dashboard') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.dashboard') }}">
        <span>Dashboard</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.dashboard') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6V11h-6v9zm0-16v7h6V4h-6z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.posts.*') && request('type', 'berita') === 'berita' ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.posts.index', ['type' => 'berita']) }}">
        <span>Berita / Artikel</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.posts.*') && request('type', 'berita') === 'berita' ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M6 4h12a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.posts.*') && request('type') === 'pengumuman' ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}">
        <span>Pengumuman</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.posts.*') && request('type') === 'pengumuman' ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 9V7a2 2 0 012-2h12a2 2 0 012 2v2l-6 3v6l-4-2v-4L4 9z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.galleries.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.galleries.index') }}">
        <span>Galeri</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.galleries.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm4 8l2-2 3 3 2-2 3 3v2H6v-2l2-2z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.teachers.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.teachers.index') }}">
        <span>Guru & Staf</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.teachers.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0H5z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.students.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.students.index') }}">
        <span>Siswa</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.students.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 20v-2a4 4 0 014-4h2a4 4 0 014 4v2H4zm10 0v-2a5 5 0 00-2.06-4H16a4 4 0 014 4v2h-6zM10 10a3 3 0 100-6 3 3 0 000 6zm8-1a2.5 2.5 0 10-5 0 2.5 2.5 0 005 0z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.programs.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.programs.index') }}">
        <span>Program</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.programs.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M7 4h10v2H7V4zm-2 4h14v2H5V8zm2 4h10v2H7v-2zm-2 4h14v2H5v-2z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.site-settings.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.site-settings.index') }}">
        <span>Pengaturan Website</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.site-settings.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm9 4a7.9 7.9 0 0 0-.16-1.58l2.02-1.57-2-3.46-2.45.99a8.1 8.1 0 0 0-2.73-1.58L13.3 2h-4.6L8.32 4.82a8.1 8.1 0 0 0-2.73 1.58l-2.45-.99-2 3.46 2.02 1.57A7.9 7.9 0 0 0 3 12c0 .54.06 1.06.16 1.58l-2.02 1.57 2 3.46 2.45-.99a8.1 8.1 0 0 0 2.73 1.58L8.7 22h4.6l.38-2.82a8.1 8.1 0 0 0 2.73-1.58l2.45.99 2-3.46-2.02-1.57c.1-.52.16-1.04.16-1.58z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.contact-messages.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.contact-messages.index') }}">
        <span>Pesan Kontak</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.contact-messages.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12l-4-2H6a2 2 0 01-2-2V6z" fill="currentColor"/>
        </svg>
    </a>

    <a class="group px-3 py-2 rounded-xl flex items-center justify-between {{ request()->routeIs('admin.student-registrations.*') ? 'bg-[#D4AF37] text-slate-900' : 'hover:bg-[#A6D8A6] hover:text-slate-900' }}" href="{{ route('admin.student-registrations.index') }}">
        <span>Pendaftaran Siswa</span>
        <svg class="h-4 w-4 {{ request()->routeIs('admin.student-registrations.*') ? 'text-slate-900' : 'text-white/80 group-hover:text-slate-900' }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M7 3h10v2H7V3zm-2 4h14v14H5V7zm3 3v2h8v-2H8zm0 4v2h5v-2H8z" fill="currentColor"/>
        </svg>
    </a>
</nav>
