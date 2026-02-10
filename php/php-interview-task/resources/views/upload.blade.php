<!DOCTYPE html>
<html>
<head><title>AI PDF Analyzer</title></head>
<body style="font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 20px;">
    <h1>Upload the File (PDF)</h1>

    <form action="{{ route('pdf.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="document" required>
        <button type="submit" style="padding: 10px 20px; background: blue; color: white; border: none; cursor: pointer;">Analyze</button>
    </form>

    @if(session('summary'))
        <div style="background: #f0f0f0; padding: 20px; margin-top: 20px; border-radius: 5px;">
            <h3>AI Analysis:</h3>
            <p style="white-space: pre-wrap;">{{ session('summary') }}</p>
        </div>
    @endif
</body>
</html>