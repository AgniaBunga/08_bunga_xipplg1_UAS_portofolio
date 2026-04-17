<div class="card" id="contact">
    <h3>Contact</h3>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/contact">
        @csrf
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="pesan" placeholder="Pesan" required></textarea>
        <button type="submit">Kirim</button>
    </form>
</div>