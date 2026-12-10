{{-- After paying, the provider loads this inside the frame on our payment page: continue in the whole window. --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Returning to {{ config('app.name') }}…</title>
  <style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:90vh;margin:0;color:#444}</style>
</head>
<body>
  <p>Checking your payment… <a href="{{ $url }}" target="_top">Continue</a></p>
  <script>
    (function () {
      var url = @json($url);
      try { window.top.location.replace(url); } catch (e) { window.location.replace(url); }
    })();
  </script>
</body>
</html>
