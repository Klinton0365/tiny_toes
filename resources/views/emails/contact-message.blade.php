<!doctype html>
<html lang="en">
  <body style="margin:0;padding:32px;background:#fffaf5;color:#4a4a4a;font-family:Arial,sans-serif;line-height:1.6;">
    <main style="max-width:640px;margin:0 auto;padding:28px;border:1px solid #eee5f2;border-radius:18px;background:#fff;">
      <h1 style="margin:0 0 20px;color:#582888;font-size:24px;">New TinyToes enquiry</h1>
      <p><strong>Name:</strong> {{ $name }}</p>
      <p><strong>Email:</strong> {{ $email }}</p>
      @if ($plan)
        <p><strong>Plan:</strong> {{ $plan }}</p>
      @endif
      <p style="margin-bottom:6px;"><strong>Message:</strong></p>
      <p style="white-space:pre-line;">{{ $body }}</p>
    </main>
  </body>
</html>
