<!DOCTYPE html>
<html lang="en">
<head>
    @include('links')
    <title>Privacy Policy | ThePrayagraj.in</title>
</head>
<body style="background-color: #f8fafc;">
    <x-header />

    <div class="internal-hero">
        <div class="container">
            <h1>Privacy Policy</h1>
            <p>Your privacy is our priority. Learn how we protect and manage your data.</p>
        </div>
    </div>

    <div class="container py-5" style="margin-top: -60px; padding-bottom: 100px;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white p-5 shadow-lg border-0" style="border-radius: 24px; border: 1.5px solid var(--border);">
                    {!! $page->content ?? 'Content not available.' !!}
                </div>
            </div>
        </div>
    </div>

    <x-footer />
    @include('scripts')
</body>
</html>