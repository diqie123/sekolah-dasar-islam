<div>
    <h2>Pendaftaran Siswa Baru</h2>

    <p><strong>Nama Siswa:</strong> {{ $studentRegistration->student_full_name }}</p>
    @if($studentRegistration->student_nick_name)
        <p><strong>Nama Panggilan:</strong> {{ $studentRegistration->student_nick_name }}</p>
    @endif
    <p><strong>Tempat, Tanggal Lahir:</strong> {{ $studentRegistration->birth_place }}, {{ optional($studentRegistration->birth_date)->format('Y-m-d') }}</p>
    <p><strong>Jenis Kelamin:</strong> {{ $studentRegistration->gender }}</p>
    <p><strong>Kelas Tujuan:</strong> {{ $studentRegistration->target_grade }}</p>

    <hr>

    <p><strong>Orang Tua:</strong> {{ $studentRegistration->parent_name }}</p>
    <p><strong>Email Orang Tua:</strong> {{ $studentRegistration->parent_email }}</p>
    <p><strong>Telepon:</strong> {{ $studentRegistration->phone }}</p>
    <p><strong>Alamat:</strong><br>{!! nl2br(e($studentRegistration->address)) !!}</p>

    @if($studentRegistration->message)
        <hr>
        <p><strong>Pesan:</strong><br>{!! nl2br(e($studentRegistration->message)) !!}</p>
    @endif
</div>

