<h1>Pesan baru dari formulir portofolio</h1>

<p><strong>Nama:</strong> {{ $contactMessage->name }}</p>
<p><strong>Email pengirim:</strong> {{ $contactMessage->email }}</p>
<p><strong>Subjek:</strong> {{ $contactMessage->subject ?: '(Tidak ada subjek)' }}</p>
<p><strong>Pesan:</strong></p>
<p style="white-space: pre-line">{{ $contactMessage->body }}</p>
