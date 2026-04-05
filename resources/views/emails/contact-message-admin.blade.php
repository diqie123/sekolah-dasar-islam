<div>
    <h2>Pesan Kontak Baru</h2>

    <p><strong>Nama:</strong> {{ $contactMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactMessage->email }}</p>
    <p><strong>Telepon:</strong> {{ $contactMessage->phone }}</p>
    <p><strong>Subjek:</strong> {{ $contactMessage->subject }}</p>

    <hr>

    <p>{!! nl2br(e($contactMessage->message)) !!}</p>
</div>

