@extends('layouts.app')
@section('title', 'Contact Ambergrove')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (231) 555-0156, WhatsApp, or send a note — Traverse City, MI crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (231) 555-0156</p>
                <p><strong>Email:</strong> hello@ambergrovehoney.example</p>
                <p><strong>Address:</strong> 140 West Front Street, Suite 150, Traverse City, MI 49684</p>
                <p><strong>Hours:</strong> Mon–Fri production · Sat farm-stand 9am–2pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
